import { execSync } from "child_process";
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const ROOT_DIR = path.resolve(__dirname, "..");

console.log("=================================================");
console.log(" Building MITS Website for Hostinger (Root Base /)");
console.log(" Domain: mitscloud.in");
console.log("=================================================");

// 1. Set environment variables for root build
process.env.VITE_BASE_PATH = "/";
process.env.BUILD_TARGET = "hostinger";

try {
  // 2. Optional CI build-time faculty sync (uses FACULTY_API_KEY env var if provided)
  console.log("\n[1/4] Syncing faculty profiles (if FACULTY_API_KEY is configured)...");
  execSync("node scripts/sync-faculty.mjs", { stdio: "inherit", cwd: ROOT_DIR, env: process.env });

  // 3. Generate sitemap
  console.log("\n[2/4] Generating sitemap...");
  execSync("node scripts/generate-sitemap.mjs", { stdio: "inherit", cwd: ROOT_DIR, env: process.env });

  // 4. Run Vite build with base="/"
  console.log("\n[3/5] Building production bundles with Vite (base: /)...");
  execSync("npx vite build --base=/", { stdio: "inherit", cwd: ROOT_DIR, env: process.env });

  // 5. Pre-render all static routes for crawler visibility
  console.log("\n[4/5] Pre-rendering static HTML routes...");
  execSync("node scripts/prerender.mjs", { stdio: "inherit", cwd: ROOT_DIR, env: process.env });

  // 6. Ensure dist/.htaccess is present with correct root rules
  console.log("\n[5/5] Verifying .htaccess in dist/ for Hostinger...");
  const htaccessContent = `# Hostinger Apache / LiteSpeed SPA & Prerender Configuration
DirectorySlash Off
ErrorDocument 404 /404.html

<IfModule mod_mime.c>
  AddType application/manifest+json .webmanifest
</IfModule>

<IfModule mod_headers.c>
  Header always unset Content-Security-Policy
  Header always set Content-Security-Policy "default-src 'self' 'unsafe-inline' 'unsafe-eval' data: blob: https:; img-src 'self' data: blob: https:; font-src 'self' data: https://fonts.gstatic.com; connect-src 'self' https:; frame-ancestors 'self';"
  Header always set X-Content-Type-Options "nosniff"
  Header always set Referrer-Policy "strict-origin-when-cross-origin"
  Header always set X-Frame-Options "SAMEORIGIN"
  Header always set Strict-Transport-Security "max-age=300" "expr=%{HTTPS} == 'on' || %{HTTP:X-Forwarded-Proto} == 'https'"

  <FilesMatch "\\.(html)$">
    Header set Cache-Control "no-cache, no-store, must-revalidate"
    Header set Pragma "no-cache"
    Header set Expires "0"
  </FilesMatch>
</IfModule>

<IfModule mod_rewrite.c>
  RewriteEngine On
  RewriteBase /

  # Block direct access to dotfiles and Laravel internals inside mits_new/
  RewriteRule ^mits_new/\\. - [F,L]
  RewriteRule ^mits_new/(app|bootstrap|config|database|resources|routes|storage|tests|vendor)(/|$) - [F,L,NC]
  RewriteRule ^mits_new/(composer\\.(json|lock)|artisan|server\\.php|webpack\\.mix\\.js|phpunit\\.xml|php\\.info\\.php|phpsettings\\.php|newinfo\\.php)$ - [F,L,NC]

  # Pass /autonomous Laravel sub-application through to public_html/autonomous/
  RewriteRule ^autonomous(/.*)?$ - [L,NC]

  # Legacy path 301 redirects
  RewriteRule ^about-us/?$ /about [R=301,L,NC]
  RewriteRule ^placement/?$ /placements [R=301,L,NC]
  RewriteRule ^contactus/?$ /contact [R=301,L,NC]
  RewriteRule ^academics/programs/?$ /departments [R=301,L,NC]
  RewriteRule ^department/9/?$ /department/cse [R=301,L,NC]
  RewriteRule ^cse-ai-ml/?$ /department/aiml [R=301,L,NC]

  # Serve pre-rendered directory index.html with HTTP 200
  RewriteCond %{REQUEST_FILENAME} -d
  RewriteCond %{REQUEST_FILENAME}/index.html -f
  RewriteRule ^(.*?)/?$ $1/index.html [L]

  # Allow direct access to existing files
  RewriteCond %{REQUEST_FILENAME} -f [OR]
  RewriteCond %{REQUEST_URI} \\.webmanifest$
  RewriteRule ^ - [L]

  # Serve legacy PDFs, images, media, documents, and static uploads from mits_new/
  RewriteCond %{REQUEST_URI} !^/mits_new/ [NC]
  RewriteCond %{REQUEST_FILENAME} !-f
  RewriteCond %{REQUEST_FILENAME} !-d
  RewriteCond "%{DOCUMENT_ROOT}/mits_new/$1" -f
  RewriteCond %{REQUEST_URI} \\.(pdf|png|jpe?g|jfif|webp|gif|svg|ico|mp4|mp3|webm|ogg|wav|woff2?|ttf|eot|otf|css|js|json|xml|txt|csv|xlsx?|docx?|pptx?|zip|html?)$ [NC]
  RewriteRule ^(.+)$ mits_new/$1 [L]

  # Serve static microsite directories (e.g. ICoCaIS2026, ChemConvergence2025) from mits_new/
  RewriteCond %{REQUEST_URI} !^/mits_new/ [NC]
  RewriteCond %{REQUEST_FILENAME} !-f
  RewriteCond %{REQUEST_FILENAME} !-d
  RewriteCond "%{DOCUMENT_ROOT}/mits_new/$1/index.html" -f
  RewriteRule ^(.*?)/?$ mits_new/$1/index.html [L]

  # Route dynamic sub-routes to index.html for React Router
  RewriteRule ^(department|placements|news-events|cells|about|faculty|international-relations|sdg|aqarcriteria|career|school-of-engineering)(/|$) index.html [L,NC]

  # Return real HTTP 404 for unknown paths
  RewriteRule ^ - [R=404,L]
</IfModule>
`;

  const distHtaccess = path.join(ROOT_DIR, "dist", ".htaccess");
  fs.writeFileSync(distHtaccess, htaccessContent, "utf8");
  console.log(" Created dist/.htaccess successfully.");

  // 5. Create ready-to-upload dist-hostinger.zip
  console.log("\n[4/4] Packing ready-to-upload dist-hostinger.zip...");
  try {
    execSync("tar -a -cf dist-hostinger.zip -C dist .", { stdio: "ignore", cwd: ROOT_DIR });
    console.log(" Created dist-hostinger.zip successfully.");
  } catch (err) {
    console.warn("Could not create zip archive automatically:", err.message);
  }

  console.log("\n=================================================");
  console.log(" SUCCESS: Hostinger build ready!");
  console.log(" Option A (Easiest): Upload 'dist-hostinger.zip' to Hostinger");
  console.log("   public_html/ and click 'Extract'.");
  console.log(" Option B: Upload all files inside 'dist/' directly.");
  console.log("=================================================\n");
} catch (error) {
  console.error("Hostinger build failed:", error);
  process.exit(1);
}
