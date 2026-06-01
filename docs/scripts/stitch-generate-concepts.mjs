/**
 * Вызов Stitch MCP (HTTP) без Cursor MCP: create_project + 3× generate_screen_from_text.
 * Ключ читается из %USERPROFILE%\.cursor\mcp.json (не коммитить ключ в репо).
 */
import { readFileSync, writeFileSync, mkdirSync } from "node:fs";
import { homedir } from "node:os";
import { join, dirname } from "node:path";
import { fileURLToPath } from "node:url";

const __dirname = dirname(fileURLToPath(import.meta.url));
const ROOT = join(__dirname, "..", "..");
const MCP_URL = "https://stitch.googleapis.com/mcp";
const OUT_DIR = join(ROOT, "docs", "exports", "stitch");

function loadApiKey() {
  const cfg = JSON.parse(
    readFileSync(join(homedir(), ".cursor", "mcp.json"), "utf8"),
  );
  const key = cfg?.mcpServers?.stitch?.headers?.["X-Goog-Api-Key"];
  if (!key) throw new Error("X-Goog-Api-Key not found in ~/.cursor/mcp.json");
  return key;
}

let sessionId = null;
let reqId = 0;

async function mcp(method, params = {}, { notification = false } = {}) {
  const body = notification
    ? { jsonrpc: "2.0", method, params }
    : { jsonrpc: "2.0", id: ++reqId, method, params };
  const headers = {
    "Content-Type": "application/json",
    Accept: "application/json, text/event-stream",
    "X-Goog-Api-Key": loadApiKey(),
  };
  if (sessionId) headers["Mcp-Session-Id"] = sessionId;

  const res = await fetch(MCP_URL, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
  });
  const sid = res.headers.get("mcp-session-id");
  if (sid) sessionId = sid;

  const text = await res.text();
  if (!res.ok) throw new Error(`HTTP ${res.status}: ${text.slice(0, 500)}`);
  if (notification || !text.trim()) return null;

  // SSE or JSON
  const lines = text.split("\n").filter((l) => l.startsWith("data: "));
  let payload;
  if (lines.length) {
    const messages = lines.map((l) => JSON.parse(l.slice(6)));
    payload =
      body.id != null
        ? messages.find((m) => m.id === body.id) ?? messages.at(-1)
        : messages.at(-1);
  } else {
    payload = JSON.parse(text);
  }

  if (payload?.error) {
    throw new Error(JSON.stringify(payload.error));
  }
  return payload?.result ?? payload;
}

async function callTool(name, args) {
  return mcp("tools/call", { name, arguments: args });
}

function readPrompt(file) {
  return readFileSync(join(ROOT, "docs", "stitch", file), "utf8").trim();
}

async function main() {
  mkdirSync(OUT_DIR, { recursive: true });

  console.log("Initializing MCP session…");
  await mcp("initialize", {
    protocolVersion: "2024-11-05",
    capabilities: {},
    clientInfo: { name: "almazservice-script", version: "1.0.0" },
  });
  await mcp("notifications/initialized", {}, { notification: true });

  console.log("Creating project…");
  const created = await callTool("create_project", {
    title: "АлмазСервис — концепции",
  });
  writeFileSync(join(OUT_DIR, "create_project_raw.json"), JSON.stringify(created, null, 2));

  const projectName =
    created?.structuredContent?.name ??
    created?.content?.[0]?.text?.match(/"name":"(projects\/\d+)"/)?.[1];
  if (!projectName || created?.isError) {
    throw new Error(`create_project failed — see create_project_raw.json`);
  }
  const projectId = projectName.replace(/^projects\//, "");
  console.log("Project:", projectName, "→ id:", projectId);

  const prompts = [
    ["A", "01-prompt-A-korporativnyj.txt"],
    ["B", "02-prompt-B-industrial-dark.txt"],
    ["C", "03-prompt-C-minimalizm.txt"],
  ];

  const manifest = { projectId, screens: [] };

  for (const [label, file] of prompts) {
    console.log(`Generating concept ${label}… (may take 1–2 min)`);
    const prompt = readPrompt(file);
    const gen = await callTool("generate_screen_from_text", {
      projectId,
      prompt,
      deviceType: "DESKTOP",
      modelId: "GEMINI_3_FLASH",
    });
    if (gen?.isError) {
      console.error(`  ${label} error:`, gen.content?.[0]?.text ?? gen);
      continue;
    }
    writeFileSync(
      join(OUT_DIR, `generate-${label}-raw.json`),
      JSON.stringify(gen, null, 2),
    );

    const screenId =
      gen?.structuredContent?.screenId ??
      gen?.structuredContent?.name?.split("/").pop() ??
      gen?.screenId;
    manifest.screens.push({ label, file, screenId, raw: `generate-${label}-raw.json` });
    console.log(`  ${label} screen:`, screenId ?? "(see raw JSON)");

    if (screenId) {
      try {
        const img = await callTool("fetch_screen_image", {
          projectId,
          screenId: String(screenId).replace(/^.*\//, ""),
        });
        const b64 =
          img?.structuredContent?.imageBase64 ??
          img?.structuredContent?.data ??
          img?.content?.find((c) => c.type === "image")?.data;
        if (b64) {
          const path = join(OUT_DIR, `stitch-${label}-1440.png`);
          writeFileSync(path, Buffer.from(b64, "base64"));
          console.log(`  Saved ${path}`);
          manifest.screens.at(-1).png = path;
        }
      } catch (e) {
        console.warn(`  fetch_screen_image failed:`, e.message);
      }
    }
  }

  writeFileSync(join(OUT_DIR, "manifest.json"), JSON.stringify(manifest, null, 2));
  console.log("Done. Manifest:", join(OUT_DIR, "manifest.json"));
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
