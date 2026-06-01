# Экспорт концепций для Figma

## Stitch (шаг 1 — выполнен)

Проект Stitch: **АлмазСервис — концепции** (`projectId` `421277114680812838`).

| Концепция | PNG для Figma | Файл |
|-----------|---------------|------|
| **A** — Корпоративный | `stitch-concept-a-1440.png` | главная, cold navy/blue |
| **B** — Industrial Dark | `stitch-concept-b-1440.png` | тёмный tech, amber CTA |
| **C** — Минимализм | `stitch-concept-c-1440.png` | светлый premium, terracotta |

Детали: [stitch/manifest.json](stitch/manifest.json). Повторная генерация: `node docs/scripts/stitch-generate-concepts.mjs` (ключ в `~/.cursor/mcp.json`).

## HTML-превью (запасной вариант)

Если нужны локальные макеты без Stitch: `concept-a|b|c-1440.png` из `docs/previews/*.html`.

## Импорт в Figma (шаг 2 — вручную)

Figma MCP на Starter **исчерпал лимит** — загрузка через UI:

1. [АлмазСервис — 3 концепции главной](https://www.figma.com/design/cmOwLsjvrI5aHxHKqXckb4)
2. Три фрейма **1440 × ~4800** (под высоту PNG Stitch):
   - `A — Корпоративный холодный`
   - `B — Industrial Dark`
   - `C — Светлый минимализм`
3. Перетащите `stitch-concept-a|b|c-1440.png` в соответствующие фреймы.

Дальше — [созвон](../sozvon-vybor-koncepcii.md), выбор одной буквы.
