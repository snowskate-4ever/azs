# Настройка Google Stitch MCP в Cursor

Официальный remote MCP Stitch для генерации UI из текстового промпта. Проект: **almazservice** (см. [docs/workflow-stitch-figma.md](../docs/workflow-stitch-figma.md)).

## Конфигурация (как в документации Google)

Глобально: `%USERPROFILE%\.cursor\mcp.json` (Windows) или `~/.cursor/mcp.json`.

```json
{
  "mcpServers": {
    "stitch": {
      "url": "https://stitch.googleapis.com/mcp",
      "headers": {
        "X-Goog-Api-Key": "ВАШ_API_KEY"
      }
    }
  }
}
```

API key: [stitch.withgoogle.com](https://stitch.withgoogle.com) → профиль → **Stitch Settings** → Create API Key.

После сохранения — перезапуск Cursor. В **Settings → MCP** у `stitch` должны появиться tools (не «No tools»).

## Основные инструменты MCP

| Tool | Назначение |
|------|------------|
| `create_project` | Создать проект Stitch |
| `list_projects` | Список проектов |
| `generate_screen_from_text` | **Новый экран** по промпту (`project_id`, `prompt`, опционально `model_id`) |
| `list_screens` / `get_screen` | Экраны в проекте |
| `fetch_screen_image` | Скриншот экрана |
| `fetch_screen_code` | HTML/CSS сгенерированного экрана |
| `extract_design_context` | Design DNA для единого стиля между экранами |

Модели (по документации): `GEMINI_3_PRO`, `GEMINI_3_FLASH`.

## Лимит генераций

У Stitch ограниченное число генераций в месяц. Для трёх концепций главной — **3 вызова** `generate_screen_from_text`.

Промпты A/B/C: `docs/stitch/01-prompt-*.txt` … `03-prompt-*.txt`.

## Рекомендуемый порядок для агента

1. `create_project` — имя, например `АлмазСервис — концепции`.
2. Три раза `generate_screen_from_text` с промптами A, B, C (desktop 1440px в тексте промпта).
3. `fetch_screen_image` или экспорт из UI Stitch → импорт в Figma: https://www.figma.com/design/cmOwLsjvrI5aHxHKqXckb4
4. Созвон — выбор одной буквы: [sozvon-vybor-koncepcii.md](../docs/sozvon-vybor-koncepcii.md).

### Обход, если Cursor не видит `stitch` MCP

Скрипт в репозитории (HTTP MCP, ключ из `~/.cursor/mcp.json`):

```bash
node docs/scripts/stitch-generate-concepts.mjs
node docs/scripts/stitch-download-screenshots.mjs
```

Важно: в `generate_screen_from_text` передавать `projectId` **без** префикса `projects/` (только числовой id).

## Если в Cursor «No tools», но статус зелёный

Известная проблема: ответ `tools/list` слишком большой (~287 KB), Cursor отбрасывает список. Обход — локальный proxy, который урезает `outputSchema` (см. [обсуждение на forum.cursor.com](https://forum.cursor.com/t/mcp-server-connected-green-dot-and-tools-discovered-in-logs-but-0-tools-in-ui-and-agent/160620)). Официальный URL в документации Google остаётся эталоном; proxy — только если tools не появляются.

## Безопасность

Не коммитить `mcp.json` с ключом в репозиторий. Ключ только в глобальном `~/.cursor/mcp.json` или в `.cursor/mcp.json` проекта, добавленном в `.gitignore`.
