# Переводы темы Sage

Каталог `languages/` подключён в `style.css` через `Domain Path: /languages`.
Загрузка text domain `sage` регистрируется в `app/setup.php` на хуке
`after_setup_theme`.

Исходные строки в коде — английские `msgid`. Русские переводы лежат в
`ru_RU.po`. Для английского `en_US` отдельный `.mo` не нужен: WordPress
использует английский `msgid` как fallback.

## Обновление переводов

Из каталога темы (`web/app/themes/sage`) при запущенном DDEV:

```bash
# 1. Обновить POT из исходников темы
npm run translate:pot

# 2. Обновить существующие .po из нового POT
npm run translate:update

# 3. Собрать .mo из .po
npm run translate:mo

# Всё сразу
npm run translate
```

Те же команды из корня проекта (`weblegko-playground`):

```bash
ddev wp i18n make-pot web/app/themes/sage web/app/themes/sage/languages/sage.pot \
  --domain=sage --include="app,resources/views,functions.php"

ddev wp i18n update-po web/app/themes/sage/languages/sage.pot \
  web/app/themes/sage/languages/ru_RU.po

ddev wp i18n make-mo web/app/themes/sage/languages web/app/themes/sage/languages
```

## Добавление языка

1. Создайте `languages/<locale>.po` (например, `de_DE.po`) на основе `sage.pot`.
2. Заполните переводы, сохраняя английские `msgid`.
3. Выполните `npm run translate:mo`.
4. Добавьте локаль в `config/languages.php` на соответствующем этапе
   подключения языка.

## Проверка

Файлы `sage.pot`, `*.po` и `*.mo` хранятся в репозитории. После изменения
переводов пересоберите `.mo` и проверьте строки через WordPress:

```bash
ddev wp eval '
add_filter("pre_determine_locale", fn () => "ru_RU");
load_theme_textdomain("sage", get_template_directory() . "/languages");
echo __("Primary Navigation", "sage"), "\n";
'
```

WordPress ищет переводы темы сначала в `WP_LANG_DIR/themes/sage-<locale>.mo`
(языковые пакеты), затем в `languages/` темы. Не устанавливайте языковой пакет
темы `sage` в `WP_LANG_DIR`, если переводы должны браться из этого каталога.
