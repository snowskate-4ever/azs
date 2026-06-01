# Docker — локальный просмотр

Сайт: **http://localhost:4444**

## Запуск

```powershell
cd c:\Users\dnkorablev\proj\almazservice
docker compose up -d
```

Первый старт занимает 1–2 минуты (скачивание образов, установка WP, ACF, активация темы и плагина).

Проверка инициализации:

```powershell
docker compose logs wp-init
```

## Вход в админку

| | |
|---|---|
| URL | http://localhost:4444/wp-admin/ |
| Логин | `admin` |
| Пароль | `admin` |

Пароль меняется через `.env.docker` (см. `.env.docker.example`).

## Остановка

```powershell
docker compose down
```

Данные БД и ядро WP сохраняются в томах `almaz_db`, `almaz_wp`. Полный сброс:

```powershell
docker compose down -v
```

## Что подключено

- Тема и плагин — bind-mount из `wordpress/wp-content/…` (правки на диске сразу видны после обновления страницы).
- ACF ставится автоматически из wordpress.org.

## Статический превью (без WP)

Концепция C: откройте `docs/previews/concept-c.html` в браузере.
