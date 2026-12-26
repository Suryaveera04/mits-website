/**
 * Build-time HTML Prerenderer for MITS Website (Audit A01 / A05 / A12 / A13)
 * Pre-renders every indexable route from public/sitemap.xml into static HTML files
 * so search crawlers receive route-specific <title>, <meta>, <link rel="canonical">,
 * JSON-LD structured data, H1 headings, body copy, and <a href> links on first load.
 */
import fs from "fs";
import path from "path";
import { fileURLToPath, pathToFileURL } from "url";
import { execSync } from "child_process";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const ROOT_DIR = path.resolve(__dirname, "..");
const DIST_DIR = path.join(ROOT_DIR, "dist");
const SSR_DIR = path.join(ROOT_DIR, "dist-ssr");
const SITEMAP_PATH = path.join(ROOT_DIR, "public", "sitemap.xml");

// Provide complete browser globals for components/hooks during Node SSR
function installSsrGlobals() {
  if (typeof globalThis.window === "undefined") {
    globalThis.window = {
      location: {
        pathname: "/university/",
        search: "",
        hash: "",
        href: "https://mits.ac.in/university/",
        origin: "https://mits.ac.in",
        protocol: "https:",
        host: "mits.ac.in",
        hostname: "mits.ac.in",
        port: "",
      },
      history: { replaceState: () => {}, pushState: () => {} },
      scrollTo: () => {},
      addEventListener: () => {},
      removeEventListener: () => {},
      matchMedia: () => ({
        matches: false,
        media: "",
        onchange: null,
        addListener: () => {},
        removeListener: () => {},
        addEventListener: () => {},
        removeEventListener: () => {},
        dispatchEvent: () => false,
      }),
      innerWidth: 1280,
      innerHeight: 800,
      pageYOffset: 0,
      scrollY: 0,
      getComputedStyle: () => ({ getPropertyValue: () => "" }),
    };
  }
  if (typeof globalThis.location === "undefined") {
    globalThis.location = globalThis.window.location;
  }
  if (typeof globalThis.IntersectionObserver === "undefined") {
    globalThis.IntersectionObserver = class {
      observe() {}
      unobserve() {}
      disconnect() {}
    };
  }
  if (typeof globalThis.ResizeObserver === "undefined") {
    globalThis.ResizeObserver = class {
      observe() {}
      unobserve() {}
      disconnect() {}
    };
  }
  if (typeof globalThis.localStorage === "undefined") {
    globalThis.localStorage = {
      getItem: () => null,
      setItem: () => {},
      removeItem: () => {},
      clear: () => {},
    };
  }
}

function getRoutesFromSitemap() {
  if (!fs.existsSync(SITEMAP_PATH)) {
    throw new Error(`Sitemap not found at ${SITEMAP_PATH}. Run generate-sitemap.mjs first.`);
  }
  const xml = fs.readFileSync(SITEMAP_PATH, "utf8");
  const locs = [...xml.matchAll(/<loc>([^<]+)<\/loc>/g)].map((m) => m[1]);
  const routes = new Set(["/"]);

  for (const loc of locs) {
    try {
      const u = new URL(loc);
      let p = u.pathname.replace(/^\/university/, "") || "/";
      if (!p.startsWith("/")) p = "/" + p;
      // Skip malformed URLs containing characters unsafe for filesystem paths
      if (p.includes("?") || p.includes("#") || p.includes("%")) continue;
      routes.add(p);
    } catch {
      // Ignore unparseable entries
    }
  }
  return Array.from(routes);
}

/**
 * Replaces default `data-rh="true"` head tags in template index.html with the
 * route's rendered Helmet head tags so there are zero duplicate tags in raw HTML.
 */
function injectRenderedContent(template, rendered) {
  let html = template;

  const { title, meta, link, script } = rendered.head;
  const routeHead = [title, meta, link, script].filter(Boolean).join("\n    ");

  if (routeHead.trim()) {
    // Strip the default data-rh="true" tags (and old fallback comments) from <head>
    html = html
      .replace(/<title\b[^>]*data-rh="true"[^>]*>[\s\S]*?<\/title>\s*/gi, "")
      .replace(/<(?:meta|link)\b[^>]*data-rh="true"[^>]*\/?>\s*/gi, "")
      .replace(/<\/head>/i, `    ${routeHead}\n  </head>`);
  }

  // Inject pre-rendered markup into <div id="root"></div>
  html = html.replace(
    /<div id="root">\s*<\/div>/i,
    `<div id="root">${rendered.html}</div>`
  );

  return html;
}

async function run() {
  const basePath =
    process.env.VITE_BASE_PATH ||
    (process.env.BUILD_TARGET === "hostinger" || process.env.BUILD_TARGET === "root"
      ? "/"
      : "/university/");

  const basename = basePath === "/" ? undefined : basePath.replace(/\/$/, "");
  const templatePath = path.join(DIST_DIR, "index.html");

  if (!fs.existsSync(templatePath)) {
    throw new Error(`dist/index.html not found at ${templatePath}. Run vite build first.`);
  }
  const template = fs.readFileSync(templatePath, "utf8");

  console.log(`\n[prerender] Building SSR bundle (base: ${basePath})...`);
  execSync(`npx vite build --ssr src/entry-server.tsx --outDir dist-ssr --base=${basePath}`, {
    stdio: "inherit",
    cwd: ROOT_DIR,
    env: process.env,
  });

  installSsrGlobals();

  const serverEntry = pathToFileURL(path.join(SSR_DIR, "entry-server.js")).href;
  const { render } = await import(serverEntry);

  const routes = getRoutesFromSitemap();
  console.log(`[prerender] Pre-rendering ${routes.length} routes...`);

  let successCount = 0;
  let errorCount = 0;

  for (const routePath of routes) {
    try {
      const rendered = await render(routePath, basename);
      if (rendered.html.includes("<!--$!-->")) {
        const msgMatch = rendered.html.match(/data-msg="([^"]*)"/);
        throw new Error(`SSR Suspense boundary errored: ${msgMatch ? msgMatch[1] : "unknown"}`);
      }
      const fullHtml = injectRenderedContent(template, rendered);

      const relDir = routePath.replace(/^\/+/, "").replace(/\/+$/, "");
      const outFile = relDir
        ? path.join(DIST_DIR, relDir, "index.html")
        : path.join(DIST_DIR, "index.html");

      fs.mkdirSync(path.dirname(outFile), { recursive: true });
      fs.writeFileSync(outFile, fullHtml, "utf8");
      successCount++;
    } catch (err) {
      errorCount++;
      console.warn(`[prerender] Failed route ${routePath}:`, err?.message || err);
    }
  }

  // Remove temporary SSR bundle
  fs.rmSync(SSR_DIR, { recursive: true, force: true });

  console.log(
    `[prerender] Completed: ${successCount} routes rendered statically${errorCount ? `, ${errorCount} skipped` : ""}.`
  );
}

run().catch((err) => {
  console.error("[prerender] Fatal error:", err);
  process.exit(1);
});
