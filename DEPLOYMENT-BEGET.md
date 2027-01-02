# Развёртывание Playground на Beget

Документ описывает production-развёртывание `weblegko-playground` на поддомене
`https://ui.weblegko.ru` (Beget shared hosting) и автоматический CI/CD через GitHub Actions.

Локальная разработка не меняется: DDEV и локальный `.env` остаются как есть.

## 1. Что публикуется

- `weblegko-playground/` — production-сайт Playground.
- `weblegko-ui/` — подключается как Composer-пакет `weblegko/ui` (Core, в release попадает в
  `vendor/weblegko/ui`).
- Компоненты темы — локальные файлы `web/app/themes/sage/app/UI/Components/`, lock и generated-файлы
  входят в release темы. Registry на production не требуется: он нужен только для CLI-установки и
  обновления компонентов в разработке.
- `weblegko-registry/` — не публикуется на Beget; это отдельный GitHub-репозиторий для CLI.
- `reference-shadcn/` — не публикуется.

Production-сайт: `https://ui.weblegko.ru`.

Публичный каталог Bedrock — `~/weblegko-playground/web/`. Корень проекта (`composer.json`,
`.env`, `config/`, `vendor/`) находится выше `web/` и не доступен из интернета.

## 2. Локальная разработка

```bash
cd weblegko-playground
ddev start
# сайт: https://weblegko-playground.ddev.site
# админка: https://weblegko-playground.ddev.site/wp/wp-admin
```

Сборка ассетов темы:

```bash
cd web/app/themes/sage
npm install
npm run build     # production-сборка Vite
npm run dev       # dev-сервер Vite
```

Правки Blade/PHP в `weblegko-ui/` видны в Playground сразу (symlink и монтирование
каталога библиотеки в web-контейнер DDEV). После правок JS библиотеки нужна
пересборка темы: `npm run build`. После изменения провайдера или Blade-кеша очистите кеш:

```bash
rm -f web/app/cache/acorn/framework/cache/packages.php web/app/cache/acorn/framework/cache/services.php
rm -f web/app/cache/acorn/framework/views/*.php
```

## 3. GitHub Actions: назначение workflow

### `weblegko-playground/.github/workflows/ci.yml` — Playground CI

Запускается на `push` и `pull_request` в `main`. Проверяет изменения без публикации:

1. Checkout `weblegko-playground` и `weblegko-ui` (`ecomsys/weblegko-ui`, ветка `main`).
2. PHP 8.4 и Composer 2.
3. `composer validate` и `composer install` в корне Playground и в теме `sage`.
4. Node.js 24, `npm ci` и `npm run build` в теме.
5. Проверка `public/build/manifest.json`.
6. PHP syntax check (`php -l`) для Playground и пакета `weblegko-ui`.
7. Pint (`composer lint`).
8. Pest (`composer test`).

### `weblegko-playground/.github/workflows/deploy.yml` — Playground Deploy

Запускается вручную через `workflow_dispatch` из ветки `main`. Выполняет проверки,
сборку production-релиза и реальную передачу файлов на Beget. В workflow есть:

- `Verify deployment branch` — запрет запуска не из `main`;
- `Preview file transfer (dry run)` — dry-run rsync, сервер не изменяется;
- `Deploy release` — реальная передача файлов через rsync;
- `Verify deployment result` — проверка результата на сервере по SSH.

### `weblegko-ui/.github/workflows/tests.yml` — Tests пакета

Запускается на `push` и `pull_request`. Проверяет `composer validate --strict`,
`composer update`, PHP lint (`src`, `config`, `tests`) и Pest на PHP 8.4.

## 4. Процесс production-деплоя

1. Разработка ведётся локально в VS Code и DDEV.
2. Изменения коммитятся и отправляются в GitHub (`git push`).
3. `ci.yml` проверяет каждый push и pull request.
4. Для публикации оператор запускает `Playground Deploy` вручную
   (GitHub → Actions → Playground Deploy → Run workflow, ветка `main`).
5. Workflow подготавливает окружение: PHP 8.4, Composer, Node.js 24.
6. Устанавливаются зависимости и запускаются проверки (`composer lint`, `composer test`).
7. Выполняется `npm ci` и `npm run build` в теме Playground. Frontend собирается
   на runner GitHub Actions, а не на сервере.
8. Устанавливаются production-зависимости без dev-пакетов:
   `composer install --no-dev` в корне и в теме.
9. Шаг `Verify production package` проверяет, что `vendor/weblegko/ui` — реальный
   каталог без symlink и с PHP-файлами. Локальные компоненты темы и generated-файлы
   проверяются тестом `LocalComponentsTest` и попадают в release вместе с темой `sage`.
10. Шаг `Prepare release directory` собирает каталог `release/`:
    копирует `composer.json`, `composer.lock`, `config/`, `vendor/`, `web/index.php`,
    `web/wp-config.php`, `web/wp/`, `web/app/mu-plugins/bedrock-autoloader.php` и тему
    `sage`, удаляет `node_modules`, проверяет manifest и отсутствие `.env` и uploads.
11. Каталог `release/` сохраняется как artifact `playground-release`.
12. `Configure SSH` создаёт ключ и `known_hosts` из GitHub Secrets.
13. `Verify Beget connection` проверяет доступ к `~/weblegko-playground/`.
14. `Preview file transfer (dry run)` запускает `rsync -rltvn ...`:
    сервер не меняется, вывод сохраняется в `rsync-dry-run.log`, показывается сводка
    (total/new/changed/deletions) и проверяется, что исключённые пути не попали в список.
15. `Deploy release` запускает `rsync -rltv ...` без `-n` и передаёт
    файлы в `~/weblegko-playground/`.
16. `Verify deployment result` вычисляет SHA-256 локального файла
    `release/web/app/themes/sage/public/build/manifest.json`, передаёт ожидаемый хеш
    в SSH-команду, вычисляет на Beget SHA-256 production manifest
    `~/weblegko-playground/web/app/themes/sage/public/build/manifest.json` и сравнивает
    хеши. При совпадении деплой считается подтверждённым. При несовпадении выводятся
    ожидаемый и фактический хеши, шаг завершается с кодом 1.

## 5. Параметры деплоя

- GitHub Secrets (значения не хранятся в репозитории):
  - `BEGET_SSH_PRIVATE_KEY`
  - `BEGET_SSH_KNOWN_HOSTS`
  - `BEGET_SSH_HOST`
  - `BEGET_SSH_USER`
- Пользователь Beget для автоматического деплоя: `webleg_ui` (из secret `BEGET_SSH_USER`).
- Целевой каталог на сервере: `~/weblegko-playground/` (домашняя директория пользователя).
- Публичный каталог сайта: `~/weblegko-playground/web/` (через `public_html`/настройки поддомена).
- Исключения rsync: `.env`, `web/app/uploads/***`, `web/app/plugins/***`.
- В `release/` также не попадают `node_modules`, `.env`, uploads и исходные `.ddev`/тесты.

Защита данных:

- `.env` никогда не передаётся и не попадает в artifact.
- `web/app/uploads/***` и `web/app/plugins/***` не перезаписываются.
- Секреты и ключи WordPress не коммитятся и не публикуются в документации.

## 6. Проверка деплоя и логи

- Логи: GitHub → Actions → выбрать workflow run → job → step. Там же виден вывод
  `Preview file transfer (dry run)` и сообщения `Verify deployment result`.
- Ожидаемое сообщение об успехе:
  `Deployment verified: production manifest SHA-256 matches release (...)`
  (в скобках выводится фактический SHA-256 production manifest).
- При несовпадении хешей шаг выводит сообщение
  `ERROR: production manifest SHA-256 does not match the release.`, затем строки
  `Expected: ...` и `Actual: ...` с ожидаемым и фактическим хешами, и завершается с кодом 1.
- Если локальный release manifest или production manifest не найден, шаг выводит ошибку
  `ERROR: release manifest was not found...` или
  `ERROR: production manifest was not found...` и завершается с кодом 1.
- Разница dry-run и реального деплоя: dry-run (`Preview file transfer (dry run)`) использует
  `rsync -n` и не меняет сервер; `Deploy release` использует `rsync` без `-n`
  и передаёт файлы.
- Реальный production-деплой подтверждён: после выполнения workflow файлы release
  переданы на сервер и доступны на сайте `https://ui.weblegko.ru`.

## 7. Первичная настройка сервера (справка)

Эти шаги выполняются один раз при создании площадки. Для обычных обновлений
достаточно GitHub Actions.

1. PHP 8.4 выбирается в панели Beget для сайта.
2. Composer 2 при необходимости устанавливается в `~/bin` аккаунта.
3. Создаются база данных и пользователь MySQL (имя базы Playground — `webleg_ui`).
4. Создаётся `~/weblegko-playground/.env` на основе `.env.example` с production-адресами
   `WP_HOME='https://ui.weblegko.ru'`, `WP_SITEURL='https://ui.weblegko.ru/wp'`.
   Соли и ключи генерируются заново; в значениях не должно быть `{{`.
5. Поддомен привязывается к публичному каталогу `~/weblegko-playground/web`.
6. Права: `.env` — `600`, записываемые каталоги `web/app/cache` и `web/app/uploads` — `775`.
7. При необходимости WP-CLI и Acorn:

   ```bash
   cd ~/weblegko-playground
   wp acorn package:discover
   wp acorn optimize
   wp acorn icons:cache
   ```

8. Очистка кешей после обновлений:

   ```bash
   wp acorn optimize:clear
   wp acorn view:clear
   wp acorn config:clear
   wp acorn icons:clear
   wp acorn optimize
   wp acorn icons:cache
   ```

Импорт production-дампа базы описан отдельно:
[`deployment/database/IMPORT-BEGET.md`](deployment/database/IMPORT-BEGET.md).

## 8. Резервное копирование и откат

1. Перед обновлением сделайте резервную копию базы данных.
2. Сохраните `.env` и каталог `public/build/`.
3. При откате восстановите базу и файлы, очистите кеши Acorn и проверьте сайт.
4. SQL-дампы и резервные копии храните вне Git и вне публичного каталога.

## 9. Безопасность

- `.env` лежит выше `web/` и не доступен из интернета.
- Не храните пароли, ключи и токены в Git и в документации.
- Используйте HTTPS.
- Не публикуйте production-дампы и резервные копии.
- Для SSH-доступа используйте отдельный deploy-ключ из GitHub Secrets.
