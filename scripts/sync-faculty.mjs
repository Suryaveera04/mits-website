/**
 * Build-time Faculty Profiles Sync Script
 *
 * Fetches public faculty profiles from the EngageAI database using the server/CI-only
 * FACULTY_API_KEY environment variable (never bundled into client JS or committed to Git)
 * and writes them to public/data/faculty-profiles.json for static serving.
 *
 * If FACULTY_API_KEY is not set, skips gracefully without failing the build.
 */
import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const ROOT_DIR = path.resolve(__dirname, "..");
const OUTPUT_FILE = path.join(ROOT_DIR, "public", "data", "faculty-profiles.json");
const FACULTY_API_URL = "https://engageai.mits.ac.in/mitsfaculty/api/v1/faculty/public-profiles";

async function syncFaculty() {
  const apiKey = process.env.FACULTY_API_KEY;
  if (!apiKey) {
    console.log("[sync-faculty] FACULTY_API_KEY not set in environment; skipping build-time faculty sync.");
    return;
  }

  try {
    const res = await fetch(FACULTY_API_URL, {
      method: "GET",
      headers: {
        "x-api-key": apiKey,
        Accept: "application/json",
      },
      signal: AbortSignal.timeout(15000),
    });

    if (!res.ok) {
      console.warn(`[sync-faculty] Upstream API returned ${res.status}; keeping bundled fallback.`);
      return;
    }

    const json = await res.json();
    if (json?.success && Array.isArray(json.data) && json.data.length > 0) {
      fs.mkdirSync(path.dirname(OUTPUT_FILE), { recursive: true });
      fs.writeFileSync(OUTPUT_FILE, JSON.stringify({ success: true, count: json.data.length, data: json.data }), "utf8");
      console.log(`[sync-faculty] Synced ${json.data.length} faculty profiles to public/data/faculty-profiles.json`);
    } else {
      console.warn("[sync-faculty] Unexpected API payload; skipping write.");
    }
  } catch (err) {
    console.warn("[sync-faculty] Sync failed cleanly without blocking build:", err?.message || err);
  }
}

syncFaculty();
