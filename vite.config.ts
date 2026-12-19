import { defineConfig, loadEnv } from "vite";
import react from "@vitejs/plugin-react-swc";
import path from "path";
import { componentTagger } from "lovable-tagger";
import { visualizer } from "rollup-plugin-visualizer";
import https from "https";
import crypto from "crypto";
import fs from "fs";

function solveAESChallenge(html: string): string | null {
  const a = html.match(/\ba=toNumbers\("([0-9a-f]+)"\)/);
  const b = html.match(/\bb=toNumbers\("([0-9a-f]+)"\)/);
  const c = html.match(/\bc=toNumbers\("([0-9a-f]+)"\)/);
  if (!a || !b || !c) return null;
  try {
    const key = Buffer.from(a[1], "hex");
    const iv  = Buffer.from(b[1], "hex");
    const enc = Buffer.from(c[1], "hex");
    const dec = crypto.createDecipheriv("aes-128-cbc", key, iv);
    dec.setAutoPadding(false);
    return Buffer.concat([dec.update(enc), dec.final()]).toString("hex");
  } catch {
    return null;
  }
}

// Cache the solved cookie — valid for 6 hours per the CMS max-age
let cachedCookie: string | null = null;
let cacheExpiry = 0;

function httpsGet(urlPath: string, cookie?: string): Promise<string> {
  return new Promise((resolve, reject) => {
    const headers: Record<string, string> = {
      "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120.0.0.0 Safari/537.36",
      "Accept": "application/json, */*",
    };
    if (cookie) headers["Cookie"] = "__test=" + cookie;

    const req = https.request(
      { hostname: "aicampus.mits.ac.in", path: "/mits-cms" + urlPath, method: "GET", headers, rejectUnauthorized: false },
      (res) => {
        let body = "";
        res.on("data", (chunk) => { body += chunk; });
        res.on("end", () => resolve(body));
      }
    );
    req.on("error", reject);
    req.end();
  });
}

// Strip leading PHP warnings/notices so JSON detection works correctly
function stripPhpWarnings(body: string): string {
  // PHP warnings end before the first '{' or '['
  const idx = body.search(/[{[]/);
  return idx > 0 ? body.slice(idx) : body;
}

async function cmsRequest(urlPath: string): Promise<string> {
  // Use cached cookie if still valid
  if (cachedCookie && Date.now() < cacheExpiry) {
    const body = stripPhpWarnings(await httpsGet(urlPath, cachedCookie));
    if (!body.trimStart().startsWith("<")) return body;
    cachedCookie = null;
  }

  const raw = await httpsGet(urlPath);
  const body = stripPhpWarnings(raw);
  if (!body.trimStart().startsWith("<")) return body;

  // AES challenge (legacy InfinityFree protection)
  const solved = solveAESChallenge(raw);
  if (!solved) throw new Error("Failed to solve AES challenge. HTML: " + raw.slice(0, 150));

  cachedCookie = solved;
  cacheExpiry = Date.now() + 5.5 * 60 * 60 * 1000;

  const retried = stripPhpWarnings(await httpsGet(urlPath, solved));
  if (retried.trimStart().startsWith("<")) throw new Error("Challenge not resolved after solving. Body: " + retried.slice(0, 150));
  return retried;
}

function cmsProxyPlugin() {
  return {
    name: "cms-proxy",
    configureServer(server: import("vite").ViteDevServer) {
      server.middlewares.use((req, res, next) => {
        const rawUrl = req.url || "";
        const cleanUrl = rawUrl.split("?")[0];
        if (cleanUrl.endsWith("/site.webmanifest") || cleanUrl.endsWith("/manifest.json")) {
          const manifestPath = path.resolve(__dirname, "public/site.webmanifest");
          if (fs.existsSync(manifestPath)) {
            res.setHeader("Content-Type", "application/manifest+json; charset=utf-8");
            res.statusCode = 200;
            res.end(fs.readFileSync(manifestPath));
            return;
          }
        }
        const strippedUrl = rawUrl.replace(/^\/university/, "");
        if (!strippedUrl.startsWith("/cms-api")) return next();
        const apiPath = strippedUrl.slice("/cms-api".length);
        const [endpointOnly, queryStr] = apiPath.split("?");
        const isImage = rawUrl.includes("get_content_image.php");
        if (isImage) {
          // Serve image as binary, not JSON
          const imgReq = () => new Promise<Buffer>((resolve, reject) => {
            const headers: Record<string, string> = {
              "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120.0.0.0 Safari/537.36",
              "Accept": "image/*,*/*",
            };
            if (cachedCookie) headers["Cookie"] = "__test=" + cachedCookie;
            const r = https.request(
              { hostname: "aicampus.mits.ac.in", path: "/mits-cms/backend" + apiPath, method: "GET", headers, rejectUnauthorized: false },
              (resp) => {
                const chunks: Buffer[] = [];
                resp.on("data", (c) => chunks.push(c));
                resp.on("end", () => {
                  const buf = Buffer.concat(chunks);
                  const ct = resp.headers["content-type"] ?? "";
                  if (ct.startsWith("image/")) resolve(buf);
                  else reject(new Error("Not an image: " + ct));
                });
              }
            );
            r.on("error", reject);
            r.end();
          });
          imgReq()
            .then((buf) => {
              res.setHeader("Content-Type", "image/jpeg");
              res.setHeader("Cache-Control", "public, max-age=86400");
              res.setHeader("Access-Control-Allow-Origin", "*");
              res.statusCode = 200;
              res.end(buf);
            })
            .catch(() => { res.statusCode = 404; res.end(); });
          return;
        }

        const isDeptMatch = (itemDept: string | undefined | null, targetDept: string): boolean => {
          if (!itemDept || !targetDept) return false;
          const a = itemDept.toLowerCase().trim();
          const b = targetDept.toLowerCase().trim();
          if (a === b) return true;
          if (b === "ai" || b === "cse-ai") {
            if (a.includes("aiml") || a.includes("machine") || a.includes("data") || a.includes("cyber")) return false;
            return a === "ai" || a === "cse-ai" || a === "artificial intelligence";
          }
          if (b === "aiml" || b === "cse-aiml") {
            return a === "aiml" || a.includes("aiml") || a.includes("machine learning");
          }
          if (b === "cse" && (a === "cse" || a.includes("computer science & eng") || a.includes("computer science and eng"))) return true;
          if (b === "cst" && (a === "cst" || a.includes("computer science and tech") || a.includes("computer science & tech"))) return true;
          if ((b === "ce" || b === "civil") && (a === "ce" || a === "civil" || a.includes("civil"))) return true;
          if ((b === "me" || b === "mech" || b === "mechanical") && (a === "me" || a === "mech" || a.includes("mech") || a.includes("mechanical"))) return true;
          if (b === "eee" && (a === "eee" || a.includes("electrical"))) return true;
          if (b === "ece" && (a === "ece" || a.includes("electronics"))) return true;
          if (b === "cseds" && (a === "cseds" || a === "ds" || a.includes("data science"))) return true;
          if (b === "csecs" && (a === "csecs" || a === "cs" || a.includes("cyber"))) return true;
          if ((b === "mca" || b === "ca" || b === "computer applications") && (a === "mca" || a === "ca" || a.includes("computer application") || a.includes("mca"))) return true;
          if (b === "mba" && (a === "mba" || a.includes("management"))) return true;
          if (b === "bsh" && (a === "bsh" || a.includes("basic science") || a.includes("humanities"))) return true;
          if (b === "ai" || a === "ai") return false;
          return a.includes(b) || b.includes(a);
        };

        // Events routing with strict department isolation
        if (endpointOnly === "/events.php") {
          const searchParams = new URLSearchParams(queryStr || "");
          const deptParam = searchParams.get("dept") || searchParams.get("department");
          const cmsUrl = deptParam
            ? `/backend/public_api/events.php?dept=${encodeURIComponent(deptParam)}`
            : "/backend/public_api/events.php";
          cmsRequest(cmsUrl)
            .then((body) => {
              try {
                const json = JSON.parse(body);
                let events = json.success ? (json.events || []) : [];
                if (deptParam && deptParam !== "all") {
                  events = events.filter((e: any) => isDeptMatch(e.department, deptParam));
                }
                res.setHeader("Content-Type", "application/json; charset=utf-8");
                res.setHeader("Access-Control-Allow-Origin", "*");
                res.statusCode = 200;
                res.end(JSON.stringify({ success: true, count: events.length, events }));
              } catch (e: any) {
                res.statusCode = 502;
                res.end(JSON.stringify({ success: false, error: e?.message, events: [] }));
              }
            })
            .catch((err) => {
              console.error("[cms-proxy] Events error:", err.message);
              res.statusCode = 502;
              res.end(JSON.stringify({ success: false, error: err.message, events: [] }));
            });
          return;
        }

        // Subjects routing to /backend/get_subjects.php
        if (endpointOnly === "/get_subjects.php" || endpointOnly === "/subjects.php") {
          const searchParams = new URLSearchParams(queryStr || "");
          const deptParam = searchParams.get("dept") || searchParams.get("department");
          cmsRequest("/backend/get_subjects.php")
            .then((body) => {
              try {
                const json = JSON.parse(body);
                let subjects = json.success ? (json.subjects || []) : [];
                if (deptParam && deptParam !== "all") {
                  subjects = subjects.filter((s: any) => isDeptMatch(s.department, deptParam));
                }
                res.setHeader("Content-Type", "application/json; charset=utf-8");
                res.setHeader("Access-Control-Allow-Origin", "*");
                res.statusCode = 200;
                res.end(JSON.stringify({ success: true, count: subjects.length, subjects }));
              } catch (e: any) {
                res.statusCode = 502;
                res.end(JSON.stringify({ success: false, error: e?.message, subjects: [] }));
              }
            })
            .catch((err) => {
              console.error("[cms-proxy] Subjects error:", err.message);
              res.statusCode = 502;
              res.end(JSON.stringify({ success: false, error: err.message, subjects: [] }));
            });
          return;
        }

        // Student projects routing to /backend/get_projects.php
        if (endpointOnly === "/get_projects.php" || endpointOnly === "/projects.php") {
          const searchParams = new URLSearchParams(queryStr || "");
          const deptParam = searchParams.get("dept") || searchParams.get("department");
          cmsRequest("/backend/get_projects.php")
            .then((body) => {
              try {
                const json = JSON.parse(body);
                let projects = json.success ? (json.projects || []) : [];
                if (deptParam && deptParam !== "all") {
                  projects = projects.filter((p: any) => isDeptMatch(p.department, deptParam));
                }
                res.setHeader("Content-Type", "application/json; charset=utf-8");
                res.setHeader("Access-Control-Allow-Origin", "*");
                res.statusCode = 200;
                res.end(JSON.stringify({ success: true, count: projects.length, projects }));
              } catch (e: any) {
                res.statusCode = 502;
                res.end(JSON.stringify({ success: false, error: e?.message, projects: [] }));
              }
            })
            .catch((err) => {
              console.error("[cms-proxy] Projects error:", err.message);
              res.statusCode = 502;
              res.end(JSON.stringify({ success: false, error: err.message, projects: [] }));
            });
          return;
        }

        const urlPath = "/backend/public_api" + apiPath;
        cmsRequest(urlPath)
          .then((body) => {
            res.setHeader("Content-Type", "application/json; charset=utf-8");
            res.setHeader("Access-Control-Allow-Origin", "*");
            res.statusCode = 200;
            res.end(body);
          })
          .catch((err) => {
            console.error("[cms-proxy] Error:", err.message);
            res.statusCode = 502;
            res.end(JSON.stringify({ success: false, error: err.message }));
          });
      });
    },
  };
}

function facultyProxyPlugin(facultyApiKey?: string) {
  return {
    name: "faculty-proxy",
    configureServer(server: import("vite").ViteDevServer) {
      server.middlewares.use((req, res, next) => {
        const rawUrl = req.url || "";
        const strippedUrl = rawUrl.replace(/^\/university/, "");
        if (!strippedUrl.startsWith("/faculty-api")) return next();
        const urlPath = "/mitsfaculty/api" + strippedUrl.slice("/faculty-api".length);
        const headers: Record<string, string> = {
          "User-Agent": "Mozilla/5.0 (compatible; MITSWeb/1.0)",
          "Accept": "*/*",
        };
        if (facultyApiKey) {
          headers["x-api-key"] = facultyApiKey;
        } else if (!urlPath.includes("/uploads/")) {
          console.warn("[faculty-proxy] FACULTY_API_KEY not set in .env.local; proxying without API key.");
        }

        const r = https.request(
          {
            hostname: "engageai.mits.ac.in",
            path: urlPath,
            method: "GET",
            headers,
            rejectUnauthorized: false,
          },
          (resp) => {
            const chunks: Buffer[] = [];
            resp.on("data", (chunk) => {
              chunks.push(Buffer.isBuffer(chunk) ? chunk : Buffer.from(chunk));
            });
            resp.on("end", () => {
              const contentType = resp.headers["content-type"] || (urlPath.includes("/uploads/") ? "image/jpeg" : "application/json");
              res.setHeader("Content-Type", contentType);
              res.setHeader("Access-Control-Allow-Origin", "*");
              res.statusCode = resp.statusCode || 200;
              res.end(Buffer.concat(chunks));
            });
          }
        );

        r.on("error", (err) => {
          console.error("[faculty-proxy] Error:", err.message);
          res.statusCode = 502;
          res.setHeader("Content-Type", "application/json");
          res.setHeader("Access-Control-Allow-Origin", "*");
          res.end(JSON.stringify({ success: false, error: err.message }));
        });
        r.end();
      });
    },
  };
}

export default defineConfig(({ mode, isSsrBuild }) => {
  const env = loadEnv(mode, process.cwd(), "");
  const facultyApiKey = env.FACULTY_API_KEY || process.env.FACULTY_API_KEY;
  const basePath =
    process.env.VITE_BASE_PATH ||
    (process.env.BUILD_TARGET === "hostinger" || process.env.BUILD_TARGET === "root"
      ? "/"
      : "/university/");

  return {
    base: basePath,
  server: {
    host: "::",
    port: 8080,
    hmr: { overlay: false },
    watch: {
      ignored: ["**/autonomous/**", "**/dist/**", "**/dist-ssr/**"],
    },
    proxy: {
      "^/(?:university/)?autonomous": {
        target: "http://127.0.0.1:8000",
        changeOrigin: true,
        rewrite: (p) => p.replace(/^\/(?:university\/)?autonomous/, "") || "/",
      },
    },
  },
  plugins: [
    react(),
    cmsProxyPlugin(),
    facultyProxyPlugin(facultyApiKey),
    mode === "development" && componentTagger(),
    !isSsrBuild && visualizer({
      filename: "dist/stats.html",
      open: false,
      gzipSize: true,
      brotliSize: true,
    }),
  ].filter(Boolean),
  resolve: {
    alias: {
      "@": path.resolve(__dirname, "./src"),
    },
  },
  build: {
    rollupOptions: {
      output: isSsrBuild
        ? {}
        : {
            manualChunks: {
              vendor: ["react", "react-dom", "react-router-dom"],
              ui: [
                "@radix-ui/react-dialog",
                "@radix-ui/react-dropdown-menu",
                "@radix-ui/react-navigation-menu",
                "@radix-ui/react-accordion",
                "@radix-ui/react-tabs",
                "@radix-ui/react-select",
                "@radix-ui/react-popover",
              ],
              motion: ["framer-motion"],
              query: ["@tanstack/react-query"],
              utils: ["clsx", "tailwind-merge", "class-variance-authority"],
            },
          },
    },
    chunkSizeWarningLimit: 600,
  },
};
});
