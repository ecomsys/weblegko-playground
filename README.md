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
- Core `weblegko/ui` подключён как Composer path-репозиторий; его исходники в
  `../weblegko-ui/` (Symlink и mount DDEV).
- Локальные компоненты установлены из Registry в
  `web/app/themes/sage/app/UI/Components/` (96 компонентов, lock в `.weblegko-ui/lock.json`).
- Generated-ассеты: `resources/js/weblegko-ui.generated.js` и
  `resources/css/weblegko-ui.generated.css`.
- Registry исходников для локальной проверки: `../weblegko-registry/`.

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

Правки Blade/PHP в локальных компонентах `app/UI/Components/` и в Core
(`../weblegko-ui/`) видны сразу (symlink и монтирование в DDEV).
После правок JS Core или локальных компонентов нужна пересборка темы.

Команды компонентов (локальный Registry):

```bash
ddev exec env WEBLEGKO_UI_REGISTRY_URL=/path/to/weblegko-registry wp acorn weblegko:status --check
ddev exec env WEBLEGKO_UI_REGISTRY_URL=/path/to/weblegko-registry wp acorn weblegko:list
ddev exec env WEBLEGKO_UI_REGISTRY_URL=/path/to/weblegko-registry wp acorn weblegko:add button
```

По умолчанию используется опубликованный Registry `github:ecomsys/weblegko-registry@main`; локальный путь нужен только для разработки и проверок.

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
