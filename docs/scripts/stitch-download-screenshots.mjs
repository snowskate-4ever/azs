import { readFileSync, writeFileSync } from "node:fs";
import { join, dirname } from "node:path";
import { fileURLToPath } from "node:url";

const __dirname = dirname(fileURLToPath(import.meta.url));
const STITCH_DIR = join(__dirname, "..", "exports", "stitch");
const OUT_DIR = join(__dirname, "..", "exports");

function findHomepageScreenshot(parsed) {
  const comps = parsed?.structuredContent?.outputComponents ?? [];
  for (const c of comps) {
    const screens = c?.design?.screens ?? [];
    const page = screens.find(
      (s) =>
        s.screenType === "DESIGN" &&
        s.screenshot?.downloadUrl &&
        (s.width === "2560" || Number(s.height) > 2000),
    );
    if (page) return { url: page.screenshot.downloadUrl, title: page.title, id: page.id };
  }
  const text = parsed?.content?.[0]?.text;
  if (text) {
    const inner = JSON.parse(text);
    for (const oc of inner.outputComponents ?? []) {
      const screens = oc?.design?.screens ?? [];
      const page = screens.find(
        (s) => s.screenType === "DESIGN" && s.screenshot?.downloadUrl,
      );
      if (page) return { url: page.screenshot.downloadUrl, title: page.title, id: page.id };
    }
  }
  return null;
}

for (const label of ["A", "B", "C"]) {
  const rawPath = join(STITCH_DIR, `generate-${label}-raw.json`);
  const parsed = JSON.parse(readFileSync(rawPath, "utf8"));
  const shot = findHomepageScreenshot(parsed);
  if (!shot) {
    console.error(`${label}: no DESIGN screenshot found`);
    continue;
  }
  const res = await fetch(shot.url);
  if (!res.ok) throw new Error(`${label}: download ${res.status}`);
  const buf = Buffer.from(await res.arrayBuffer());
  const out = join(OUT_DIR, `stitch-concept-${label.toLowerCase()}-1440.png`);
  writeFileSync(out, buf);
  console.log(`${label}: ${out} (${buf.length} bytes) — ${shot.title}`);
}
