# Развёртывание Weblegko UI Playground на Beget Shared Hosting

Документ описывает воспроизводимый сценарий переноса `weblegko-playground/` на поддомен
`https://ui.weblegko.ru` без Docker и DDEV. Локальная разработка при этом не меняется:
DDEV и локальный `.env` остаются как есть.

## 0. Что остаётся локальным

- `reference-shadcn/` не публикуется.
- `weblegko-ui/` публикуется отдельно и подключается как Composer-пакет `weblegko/ui`.
- Playground не содержит секретов в Git: реальные значения `.env` не коммитятся.

## 1. Создание проекта на Beget

1. Создайте каталог проекта в домашней директории аккаунта Beget, например:

   ```bash
   mkdir -p ~/weblegko-playground
   ```

2. Загрузите содержимое локального `weblegko-playground/` в `~/weblegko-playground`,
   кроме каталогов, которые создаются автоматически:

   - `.ddev/`
   - `vendor/` (корневой и темы)
   - `web/wp/`
   - `web/app/cache/`
   - `web/app/uploads/` (только если не нужна история загрузок)
   - `node_modules/`
   - `.env`

3. Убедитесь, что публичным каталогом сайта является `~/weblegko-playground/web`.
   В панели Beget задайте корневой каталог сайта/поддомена `weblegko-playground/web`.
   Если панель не позволяет выбрать каталог, сделайте резервную копию `~/public_html`,
   затем замените его символической ссылкой:

   ```bash
   mv ~/public_html ~/public_html.backup.$(date +%Y%m%d)
   ln -sfn ~/weblegko-playground/web ~/public_html
   ```

   Не размещайте `.env`, `composer.json`, исходники темы и кэши внутри публичного
   каталога без защиты. В Bedrock `.env` уже лежит на один уровень выше `web/`.

## 2. Настройка PHP 8.4

1. В панели Beget выберите PHP 8.4 для сайта `ui.weblegko.ru`.
2. Проверьте через SSH:

   ```bash
   php -v
   ```

   Ожидается PHP 8.4.x.

3. Если Composer на аккаунте отсутствует, установите локальную копию:

   ```bash
   mkdir -p ~/bin
   cd ~
   php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
   php composer-setup.php --install-dir=$HOME/bin --filename=composer
   php -r "unlink('composer-setup.php');"
   export PATH=$HOME/bin:$PATH
   composer --version
   ```

   Добавьте `export PATH=$HOME/bin:$PATH` в `~/.bashrc`, чтобы команда работала в новых сессиях.

## 3. Создание базы данных

1. Создайте базу данных MySQL/MariaDB и пользователя в панели Beget.
2. Сохраните значения:
   - имя базы;
   - имя пользователя;
   - пароль;
   - хост (обычно `localhost`).
3. Не публикуйте эти значения в Git и отчётах.

## 4. Подключение домена и SSL

1. Поддомен `ui.weblegko.ru` уже создан. DNS и SSL не меняйте вручную.
2. Дождитесь выпуска SSL-сертификата.
3. После выпуска используйте `https://ui.weblegko.ru` в `.env`.
4. Если панель Beget предлагает принудительное HTTPS, включайте его только после
   успешной проверки сайта по HTTPS.

## 5. Установка Composer-зависимостей

1. Установите WP-CLI, если он недоступен:

   ```bash
   cd ~/weblegko-playground
   curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
   php wp-cli.phar --info
   chmod +x wp-cli.phar
   mv wp-cli.phar ~/bin/wp
   wp --info
   ```

2. Установите корневые зависимости Bedrock:

   ```bash
   cd ~/weblegko-playground
   composer install --no-dev --optimize-autoloader
   ```

   Команда создаёт `web/wp/`, `vendor/` и устанавливает WordPress core.

3. Перед установкой зависимостей темы переключите `weblegko/ui` с локального
   path-репозитория на производственный вариант.

   Локальный вариант в `web/app/themes/sage/composer.json`:

   ```json
   "repositories": [
     {
       "type": "path",
       "url": "../../../../../weblegko-ui",
       "options": { "symlink": true }
     }
   ],
   "require": {
     "weblegko/ui": "@dev"
   }
   ```

   Вариант A — после публикации `v0.1.0` и регистрации на Packagist:

   ```json
   "require": {
     "weblegko/ui": "^0.1.0"
   }
   ```

   Репозиторий `repositories` можно удалить.

   Вариант B — до регистрации на Packagist, через GitHub VCS:

   ```json
   "repositories": [
     {
       "type": "vcs",
       "url": "https://github.com/ecomsys/weblegko-ui.git"
     }
   ],
   "require": {
     "weblegko/ui": "dev-main"
   },
   "minimum-stability": "dev",
   "prefer-stable": true
   ```

4. Установите зависимости темы:

   ```bash
   cd ~/weblegko-playground/web/app/themes/sage
   composer install --no-dev --optimize-autoloader
   ```

   Если Composer не хватает памяти:

   ```bash
   php -d memory_limit=512M ~/bin/composer install --no-dev --optimize-autoloader
   ```

5. Проверьте обнаружение пакетов Acorn:

   ```bash
   cd ~/weblegko-playground
   wp acorn package:discover
   ```

## 6. Установка Weblegko UI

1. Пакет `weblegko/ui` устанавливается вместе с зависимостями темы.
2. Провайдер `Weblegko\UI\WeblegkoServiceProvider` обнаруживается Acorn автоматически
   через `extra.acorn.providers` в `composer.json` пакета.
3. Конфигурация пакета объединяется автоматически. Публикация конфига не обязательна:

   ```bash
   wp acorn vendor:publish --tag=weblegko-ui-config
   ```

4. Blade namespace `ui` и компоненты регистрируются автоматически.
5. Установите и закэшируйте иконки:

   ```bash
   cd ~/weblegko-playground
   wp acorn icons:cache
   ```

## 7. Настройка Sage и Acorn

1. Активируйте тему:

   ```bash
   cd ~/weblegko-playground
   wp theme activate sage
   ```

2. Оптимизируйте Acorn:

   ```bash
   wp acorn optimize
   ```

3. Проверьте состояние:

   ```bash
   wp acorn about
   ```

   В production должны быть `Environment: production` и `Debug Mode: OFF`.

4. Сбросьте кэши при необходимости:

   ```bash
   wp acorn optimize:clear
   wp acorn view:clear
   wp acorn config:clear
   wp acorn icons:clear
   ```

## 8. Сборка и загрузка Vite assets

1. Node.js на сервере не требуется.
2. Соберите assets локально или в CI:

   ```bash
   cd web/app/themes/sage
   npm ci
   npm run build
   ```

   Vite запишет результат в `public/build/`.

3. Загрузите каталог `web/app/themes/sage/public/build/` на сервер по тому же пути.
   Нужны файлы:

   - `public/build/manifest.json`
   - `public/build/assets/*`

4. Проверьте, что layout использует директиву `@vite`:

   ```blade
   @vite(['resources/css/app.css', 'resources/js/app.js'])
   ```

5. В production Playground не обращается к Vite dev server. Убедитесь, что на сервере
   не запущен `npm run dev`.

6. Порядок сборки: сначала Composer, затем Vite. CSS и JS импортируют файлы из
   `vendor/weblegko/ui/`, поэтому пакет должен быть установлен до сборки.

## 9. Настройка `.env`

1. Создайте `~/weblegko-playground/.env` на основе `.env.example`.
2. Заполните значения:

   ```env
   DB_NAME='имя_базы'
   DB_USER='пользователь'
   DB_PASSWORD='пароль'
   DB_HOST='localhost'

   WP_ENV='production'
   WP_HOME='https://ui.weblegko.ru'
   WP_SITEURL='https://ui.weblegko.ru/wp'

   AUTH_KEY='...'
   SECURE_AUTH_KEY='...'
   ...
   ```

3. Сгенерируйте уникальные ключи и соли (например, через https://roots.io/salts.html).
   В значениях не используйте последовательность `{{`.
4. `WP_DEBUG` в production не должен быть включён. Файл `config/environments/production.php`
   принудительно задаёт `WP_DEBUG=false`. Дополнительно можно добавить `WP_DEBUG=false` в `.env`.
5. `PLAYGROUND_DOCS_URL` обычно не нужен: при пустом значении используются
   относительные пути через `home_url()`.
6. Ограничьте права:

   ```bash
   chmod 600 ~/weblegko-playground/.env
   ```

## 10. Права на директории

```bash
cd ~/weblegko-playground
chmod 755 web web/app web/app/themes web/app/themes/sage
find web/app/cache -type d -exec chmod 775 {} \;
chmod 775 web/app/uploads
find web/app/uploads -type d -exec chmod 775 {} \;
rm -f web/app/debug.log
```

Убедитесь, что PHP может писать в `web/app/cache/acorn/` и `web/app/uploads/`.

## 11. Проверка главной страницы

```bash
curl -s -o /dev/null -w "%{http_code}\n" https://ui.weblegko.ru/
```

Ожидается `200`. Откройте страницу в браузере и проверьте:

- загрузка CSS и JS без 404;
- отсутствие ошибок в консоли;
- работа переключателя светлой/тёмной темы;
- отсутствие горизонтальной прокрутки на мобильной ширине.

## 12. Проверка всех страниц компонентов

Проверьте ключевые страницы:

```bash
for p in / /components/ /components/button/ /components/dialog/ /components/data-table/ /docs/production/; do
  printf "%s " "$p"
  curl -s -o /dev/null -w "%{http_code}\n" "https://ui.weblegko.ru$p"
done
```

Все ответы должны быть `200`. При необходимости проверьте остальные страницы
из `resources/views/playground/manifest.php`.

## 13. Очистка кэшей

После изменения конфигурации, пакета или шаблонов:

```bash
cd ~/weblegko-playground
wp acorn optimize:clear
wp acorn view:clear
wp acorn config:clear
wp acorn icons:clear
wp acorn optimize
wp acorn icons:cache
```

Скомпилированные представления лежат в `web/app/cache/acorn/framework/views/`,
кэш фреймворка — в `web/app/cache/acorn/framework/cache/`.

## 14. Обновление пакета в будущем

1. Обновите источник пакета:
   - через Packagist: `composer update weblegko/ui`;
   - через VCS: измените версию в `composer.json`, затем `composer update weblegko/ui`.
2. Пересоберите assets локально или в CI:

   ```bash
   cd web/app/themes/sage
   npm ci
   npm run build
   ```

3. Загрузите новый `public/build/`.
4. Очистите кэши:

   ```bash
   wp acorn optimize:clear
   wp acorn view:clear
   wp acorn package:discover
   ```

5. Проверьте главную страницу и несколько страниц компонентов.

## 15. Резервное копирование и откат

1. Перед обновлением сделайте резервную копию базы данных (панель Beget или `mysqldump`).
2. Сохраните копию каталога `public/build/` и `.env`.
3. При откате:
   - восстановите базу данных;
   - восстановите файлы проекта и `public/build/`;
   - выполните очистку кэшей из раздела 13;
   - проверьте главную страницу.

## Безопасность

- `.env` лежит выше `web/` и не доступен из интернета.
- Отключите листинг каталогов и доступ к скрытым файлам в `web/.htaccess`:

  ```apache
  Options -Indexes
  <FilesMatch "^\.">
    Require all denied
  </FilesMatch>
  ```

- Удалите `web/app/debug.log`, если он остался от разработки.
- `DISALLOW_FILE_EDIT` и `DISALLOW_FILE_MODS` включены в базовой конфигурации Bedrock.
- Используйте HTTPS после выпуска сертификата.
- Не храните пароли и токены в Git.
- Проверяйте права файлов: `.env` — `600`, каталоги — `755/775`, записываемые каталоги — `775`.

## Опционально: cron

Если `DISABLE_WP_CRON=true`, добавьте системное задание в панели Beget:

```bash
*/5 * * * * cd ~/weblegko-playground && php ~/bin/wp cron event run --due-now >/dev/null 2>&1
```

Если `DISABLE_WP_CRON` не включён, WordPress будет вызывать cron при посещениях сайта.

## Ограничения Shared Hosting

- На сервере не требуются root, Docker, VPS и глобальный Node.js.
- Composer 2 устанавливается в аккаунт пользователя.
- PHP 8.4 выбирается в панели Beget.
- Команды `wp acorn ...` выполняются через WP-CLI.
- Если какая-либо команда недоступна в панели Beget, используйте локальную сборку
  и загрузку готовых файлов.
- Реальный deployment на Beget должен быть проверен отдельно после выполнения
  всех шагов. Этот документ и локальная симуляция не подтверждают работу на
  реальном хостинге.
