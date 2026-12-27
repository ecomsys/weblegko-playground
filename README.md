# Weblegko UI Playground

Демонстрационный и документационный сайт библиотеки `weblegko/ui` на WordPress (Bedrock),
Roots Sage 11 и Acorn 6. Production: `https://ui.weblegko.ru`.

## Состав

- Bedrock: публичный корень — `web/`, конфигурация — `config/`, `.env` лежит выше `web/`.
- Тема: `web/app/themes/sage/` (Sage 11, Blade, Vite, Tailwind CSS 4, Alpine.js).
- Layout: `resources/views/layouts/app.blade.php`.
- Документация: `resources/views/playground/docs/*.blade.php`.
- Компоненты: `resources/views/playground/demos/<slug>.blade.php`.
- Список страниц и навигация: `resources/views/playground/manifest.php`.
- Библиотека `weblegko/ui` подключена как Composer path-репозиторий.

## Локальный запуск

```bash
ddev start
# сайт:     https://weblegko-playground.ddev.site
# админка:  https://weblegko-playground.ddev.site/wp/wp-admin (admin / admin)
```

Сборка ассетов темы:

```bash
cd web/app/themes/sage
npm install
npm run build
```

Правки Blade/PHP в `../weblegko-ui/` видны сразу (symlink и монтирование в DDEV).
После правок JS библиотеки нужна пересборка темы.

## Проверки

```bash
composer lint   # Pint
composer test   # Pest
```

- CI: `.github/workflows/ci.yml` (push и pull request в `main`).
- Деплой: `.github/workflows/deploy.yml` (ручной запуск из `main`).
- Инструкция по деплою: [`DEPLOYMENT-BEGET.md`](DEPLOYMENT-BEGET.md).
- Импорт базы: [`deployment/database/IMPORT-BEGET.md`](deployment/database/IMPORT-BEGET.md).

Общая документация проекта — в корне монорепозитория: `README.md`, `COMPONENTS.md`,
`ROADMAP.md`, `AGENTS.md`.
