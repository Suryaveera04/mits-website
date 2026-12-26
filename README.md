# MITS Deemed to be University — Official Website

Official web platform for **Madanapalle Institute of Technology & Science (MITS) — Deemed to be University**, built with React, TypeScript, Vite, Tailwind CSS, and build-time static HTML pre-rendering, paired with the Laravel Autonomous sub-application mounted at `/autonomous`.

---

## Key Architecture & Features

- **Modern React + TypeScript Frontend (`src/`)**: Responsive university portal covering Academics, Departments, Admissions, Placements, Research, Faculty Directory, NAAC/IQAC/NIRF Disclosures, Cells, SDGs, and Campus Life.
- **Build-Time HTML Pre-Rendering (`scripts/prerender.mjs`, `src/entry-server.tsx`)**: Pre-renders all **306** canonical routes from `public/sitemap.xml` into static `index.html` files so search engines (Googlebot) and AI crawlers receive complete metadata, `<link rel="canonical">`, Schema.org `JSON-LD`, descriptive `<h1>`/`<h2>` headings, copy, and `<a href>` navigation links on first load without requiring client-side JavaScript execution.
- **Dual Deployment Targets**:
  - **Root Domain / Hostinger (`npm run build:hostinger`)**: Builds with `--base=/` (e.g. `https://mitscloud.in/`), generates security/redirect `.htaccess` rules, pre-renders static routes, passes `/autonomous` through cleanly, and packages `dist-hostinger.zip`.
  - **Subpath Build (`npm run build`)**: Builds with default `/university/` base (for `https://mits.ac.in/university/`).
- **Autonomous Laravel Portal (`autonomous/`)**: Standalone Laravel 8 application served under `/autonomous` (`https://mitscloud.in/autonomous`), documented in [MITS_Autonomous_Laravel_Structure_Guide.docx](MITS_Autonomous_Laravel_Structure_Guide.docx).
- **Server-Only CMS & Faculty Sync (`vite.config.ts`, `scripts/sync-faculty.mjs`)**: Keeps `FACULTY_API_KEY` out of client bundles by syncing faculty data at build time (CI/local) and proxying CMS/Faculty APIs in local dev.
- **Automated Instagram Highlights Sync (`scripts/sync-instagram.mjs`)**: Refreshes `public/gallery/instagram/*.webp` and `public/data/trending-feed.json` every 8 hours via GitHub Actions.

---

## Tech Stack

| Layer | Technologies |
| :--- | :--- |
| **Frontend** | React 18, TypeScript 5.8, Vite 7, React Router 6, TanStack React Query, `react-helmet-async` |
| **UI & Styling** | Tailwind CSS 3, shadcn/ui (Radix UI primitives), Lucide Icons, Framer Motion |
| **Pre-Rendering & SEO** | Node SSR (`src/entry-server.tsx` + `scripts/prerender.mjs`), XML Sitemap generator (`scripts/generate-sitemap.mjs`), Apache `.htaccess` hardening |
| **Testing & Quality** | Vitest 3 (`jsdom`, Testing Library), ESLint 9 |
| **Autonomous Sub-App** | PHP 7.3+/8.x, Laravel 8 (`autonomous/`), `encore/laravel-admin` |
| **Edge / Dev Proxy** | Cloudflare Worker (`cloudflare-worker/cms-proxy.js`) & Vite middleware proxies (`vite.config.ts`) |

---

## Project Structure

```text
.
├── .github/workflows/       # CI/CD workflows (build, Hostinger deploy, Instagram sync)
├── autonomous/              # Laravel 8 sub-application for /autonomous portal
├── cloudflare-worker/       # Cloudflare Worker CMS proxy (cms-proxy.js, wrangler.toml)
├── public/
│   ├── data/                # Static & synced JSON feeds (trending-feed.json, etc.)
│   ├── gallery/             # Media assets & synced Instagram highlights
│   ├── .htaccess            # Security headers, single-hop 301 redirects, SPA & 404 routing
│   ├── robots.txt           # Search & AI crawler rules + sitemap pointers
│   └── sitemap.xml          # Generated canonical sitemap (300+ routes)
├── scripts/
│   ├── build-hostinger.mjs  # Full Hostinger root (/) build + pre-render + zip packager
│   ├── generate-sitemap.mjs # Generates public/sitemap.xml from app routes & data
│   ├── prerender.mjs        # SSR pre-renderer for all sitemap routes into dist/
│   ├── sync-faculty.mjs     # Build-time faculty sync using FACULTY_API_KEY
│   └── sync-instagram.mjs   # Instagram highlights fetcher & WebP optimizer
├── src/
│   ├── components/          # Shared UI, Header, Footer, SEO, departments & cells widgets
│   ├── config/              # Site & navigation configuration
│   ├── data/                # Structured curriculum, SEO metadata, disclosures & page datasets
│   ├── hooks/               # Custom React hooks (CMS, faculty, scroll, media queries)
│   ├── pages/               # Route-level page components
│   ├── test/                # Vitest unit & SEO regression tests (seoAndSitemap.test.ts)
│   ├── App.tsx              # Route definitions & providers
│   ├── entry-server.tsx     # Node SSR entry used during build-time pre-rendering
│   └── main.tsx             # Client entry point
├── index.html               # HTML shell with data-rh markers overridden per pre-rendered route
├── package.json             # Project dependencies & npm scripts
├── vite.config.ts           # Vite build, manual chunks & local API/Autonomous proxies
└── vitest.config.ts         # Vitest configuration
```

---

## Prerequisites

- **Node.js** `20+` and **npm**
- **PHP** `8.x` *(optional — only required if running the `/autonomous` Laravel app locally via `npm run autonomous:serve`)*

---

## Local Development Setup

1. **Clone the repository**
   ```sh
   git clone https://github.com/mitsu3636/mits-website.git
   cd mits-website
   ```

2. **Install dependencies**
   ```sh
   npm install
   ```

3. **Configure local environment variables (optional)**
   ```sh
   cp .env.example .env.local
   ```
   Fill in `FACULTY_API_KEY` in `.env.local` if you need live EngageAI faculty syncing/proxying locally.
   > **Security Notice:** Never commit `.env.local`, `.env.*.local`, `autonomous/.env`, or expose API keys with a `VITE_` prefix. `FACULTY_API_KEY` is read strictly on the Node build/proxy side.

4. **Start the development server**
   ```sh
   npm run dev
   ```
   Runs Vite on `http://localhost:8080`.

5. **Run the Autonomous Laravel sub-app locally (optional)**
   In a second terminal:
   ```sh
   npm run autonomous:serve
   ```
   Starts PHP's built-in server on `http://127.0.0.1:8000`, automatically proxied from Vite's `/autonomous` route.

---

## Available Scripts

| Command | Description |
| :--- | :--- |
| `npm run dev` | Start Vite dev server on port `8080` with CMS, faculty, and `/autonomous` proxies. |
| `npm run build` | Sync faculty (if key set), regenerate `sitemap.xml`, build Vite bundle (`/university/`), and pre-render all static HTML routes to `dist/`. |
| `npm run build:hostinger` | Build for Hostinger root domain (`/`), pre-render all routes, generate `dist/.htaccess`, and create `dist-hostinger.zip`. |
| `npm run build:dev` | Run a development-mode Vite build. |
| `npm run preview` | Preview the built `dist/` bundle locally. |
| `npm run sitemap` | Regenerate `public/sitemap.xml`. |
| `npm run sync:faculty` | Fetch faculty profiles into `public/data/faculty-profiles.json` when `FACULTY_API_KEY` is set. |
| `npm run sync:instagram` | Sync latest campus Instagram highlights into `public/gallery/instagram/` and `public/data/trending-feed.json`. |
| `npm run test` | Run Vitest test suite once (including `src/test/seoAndSitemap.test.ts`). |
| `npm run test:watch` | Run Vitest in watch mode. |
| `npm run lint` | Run ESLint across the repository (`autonomous/` and `dist/` ignored). |
| `npm run autonomous:serve` | Serve `autonomous/` locally at `127.0.0.1:8000`. |

---

## Deployment & CI/CD Workflows

GitHub Actions workflows live in `.github/workflows/`:

1. **`deploy-hostinger.yml` (Hostinger Deployment)**:
   - Triggered on pushes to `main` or manual `workflow_dispatch`.
   - Runs `npm run build:hostinger` and deploys `dist/` and `dist/.htaccess` to Hostinger via SCP.
   - Required repository secrets: `HOSTINGER_SSH_HOST`, `HOSTINGER_SSH_USERNAME`, `HOSTINGER_SSH_PRIVATE_KEY` (or `HOSTINGER_SSH_PASSWORD`), `HOSTINGER_SSH_PORT`, `HOSTINGER_REMOTE_PATH`, and `FACULTY_API_KEY`.
2. **`build.yml` (GitHub Pages `deploy` branch + cPanel SSH)**:
   - Runs `npm run build`, publishes `./dist` to the `deploy` branch, and syncs to cPanel when configured.
   - Required repository secrets: `FACULTY_API_KEY`, `CPANEL_HOST`, `CPANEL_PORT`, `CPANEL_USER`, `CPANEL_SSH_KEY`.
3. **`sync-instagram.yml` (Scheduled Media Sync)**:
   - Runs every 8 hours (`0 */8 * * *`) or manually, executes `node scripts/sync-instagram.mjs`, and commits updated highlight assets back to `main`.

> **Deploying `autonomous/`**: The `/autonomous` Laravel application is excluded from the Vite `dist/` bundle and sits in `autonomous/` (with `.htaccess` pass-through already enabled in root `dist/.htaccess`). Ensure `autonomous/.env` on the server is configured with production database credentials and run `php artisan view:clear` after updating Blade templates under `autonomous/resources/views/`.

---

## Verification Before Pushing

```sh
npx tsc --noEmit
npm run lint
npm run test
npm run build:hostinger
```
