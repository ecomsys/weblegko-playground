<?php

return [
    'title' => 'Настройка и ассеты',
    'description' => 'Обнаружение service provider, импорт CSS и JavaScript, настройка Vite и Alpine в теме Sage 11.',
    'codeTitles' => [
        'setup.1' => 'weblegko-ui/composer.json',
        'setup.2' => 'Терминал',
        'setup.3' => 'resources/css/app.css',
        'setup.4' => 'resources/js/app.js',
        'setup.5' => 'Терминал',
        'setup.6' => 'layouts/app.blade.php',
        'setup.7' => 'Терминал',
        'setup.8' => 'vite.config.js',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Service provider и обнаружение Acorn</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Провайдер не регистрируется вручную. Файл composer.json пакета объявляет его в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">extra.acorn.providers</code>,
      и Acorn обнаруживает его во время package discovery:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.1\']" :code="$snippets[\'setup.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      В методе boot <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Weblegko\\UI\\WeblegkoServiceProvider</code>
      объединяет конфигурацию пакета, регистрирует локальные компоненты из
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>
      под пространством имён <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">App\\UI\\Components</code>
      и Blade-префиксом <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::</code>,
      добавляет алиасы <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::switch</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::empty</code> и
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::native-select-optgroup</code>,
      регистрирует макрос атрибутов <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">twMerge</code>
      и CLI-команды <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko:*</code>.
      После установки или удаления компонентов провайдер очищает Blade-кеш и пересобирает Composer autoload. Перед использованием компонента установите его:
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:add button</code>.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.2\']" :code="$snippets[\'setup.2\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Запустите эту команду, когда пакет добавляется в существующий проект или когда Acorn сообщает,
      что провайдер отсутствует. Она пересоздаёт закешированный манифест пакетов.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Подключение CSS</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Core поставляет сырой CSS-токенов и базовых стилей, а не скомпилированные ассеты. Импортируйте
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.css</code>
      из Core и generated-файл <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.generated.css</code>,
      затем добавьте <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;source</code>
      для локальных компонентов <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>.
      Generated-файл создаёт CLI и импортирует CSS только установленных компонентов. Следующий пример
      предполагает, что тема находится в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">web/app/themes/&lt;theme&gt;</code>,
      а Core установлен в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">vendor/</code> темы.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.3\']" :code="$snippets[\'setup.3\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.css</code>
      импортирует <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">tw-animate.css</code>,
      определяет дизайн-токены и пользовательские варианты, а также содержит базовые стили для tooltip,
      scroll areas, slider и rem-основанных ширин рамок. Он опирается на обработку Tailwind CSS 4; это не
      самостоятельный CSS. Компонентные стили лежат в установленных компонентах и подключаются через generated CSS.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Подключение JavaScript и Alpine.js</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Alpine.js предоставляет тема. Core не импортирует и не включает Alpine; generated-файл
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">resources/js/weblegko-ui.generated.js</code>
      импортирует JS-модули только установленных компонентов и экспортирует
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">install()</code>.
      Для импорта runtime из Core добавьте alias <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;weblegko-ui</code> в Vite.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.4\']" :code="$snippets[\'setup.4\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Установите Alpine в теме, если его нет:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.5\']" :code="$snippets[\'setup.5\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">install()</code>
      идемпотентна: она запоминает экземпляр Alpine и регистрирует каждый модуль один раз. Если тема
      запускает Alpine в другом месте, вызовите
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">install(Alpine)</code>
      до <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Alpine.start()</code>.
      Не загружайте вторую копию Alpine на той же странице. Статические компоненты, такие как Button,
      Badge, Card или Table, не нуждаются в JavaScript.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Vite в теме</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      У Weblegko UI нет плагина Vite. Сборка Vite вашей темы обрабатывает импорты выше. Используйте
      стандартную настройку Sage 11 с
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;tailwindcss/vite</code>
      и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">laravel-vite-plugin</code>,
      и загружайте точки входа в Blade-layout:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.6\']" :code="$snippets[\'setup.6\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Generated JavaScript импортирует runtime Core по alias
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;weblegko-ui/runtime.js</code>.
      Добавьте alias в конфигурацию Vite темы:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.8\']" :code="$snippets[\'setup.8\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Запускайте скрипты темы из каталога темы. Playground использует Vite с
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">base: \'/app/themes/sage/public/build/\'</code>
      и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;roots/vite-plugin</code>
      для записей редактора WordPress и theme.json. Копируйте эти записи только если ваша тема их использует.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.7\']" :code="$snippets[\'setup.7\']" />
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Что автоматически, а что вручную</h2>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Задача</th>
            <th class="px-3 py-2 font-medium">Режим</th>
            <th class="px-3 py-2 font-medium">Примечания</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Service provider</td>
            <td class="px-3 py-2 text-muted-foreground">Автоматически</td>
            <td class="px-3 py-2 text-muted-foreground">Обнаружение Acorn из composer.json пакета; запустите package:discover, если закешировано.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Blade-представления и компоненты</td>
            <td class="px-3 py-2 text-muted-foreground">Локально, из Registry</td>
            <td class="px-3 py-2 text-muted-foreground">Компоненты устанавливаются через wp acorn weblegko:add в app/UI/Components/; провайдер регистрирует их под пространством имён ui и namespace App\UI\Components.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Объединение конфигурации</td>
            <td class="px-3 py-2 text-muted-foreground">Автоматически</td>
            <td class="px-3 py-2 text-muted-foreground">mergeConfigFrom читает конфигурацию пакета. Публикуйте только для настройки.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Импорт CSS и пути source</td>
            <td class="px-3 py-2 text-muted-foreground">Вручную</td>
            <td class="px-3 py-2 text-muted-foreground">Добавьте в app.css темы, чтобы Tailwind компилировал токены и утилиты.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">JavaScript-модули</td>
            <td class="px-3 py-2 text-muted-foreground">Вручную</td>
            <td class="px-3 py-2 text-muted-foreground">Импортируйте install из weblegko-ui.generated.js и вызовите install(Alpine) в app.js темы.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Alpine, Tailwind, Vite</td>
            <td class="px-3 py-2 text-muted-foreground">Вручную</td>
            <td class="px-3 py-2 text-muted-foreground">Установите и настройте в теме; пакет их не включает.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Blade Icons и Lucide</td>
            <td class="px-3 py-2 text-muted-foreground">Автоматические зависимости</td>
            <td class="px-3 py-2 text-muted-foreground">Устанавливаются Composer вместе с Core. Компонент icon устанавливается CLI из Registry. Необязательный icons:cache — шаг продакшена.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Публикация конфигурации</td>
            <td class="px-3 py-2 text-muted-foreground">Вручную, необязательно</td>
            <td class="px-3 py-2 text-muted-foreground">wp acorn vendor:publish --tag=weblegko-ui-config.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Только для Playground</h2>
    <div class="grid gap-3 sm:grid-cols-2">
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <p class="text-sm font-medium text-foreground">Не часть пакета</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">
          Скрипт масштабирования viewport в layout этого Playground, переключатель тёмной темы с localStorage
          и файл монтирования DDEV docker-compose — примеры Playground. Они не поставляются Weblegko UI.
        </p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <p class="text-sm font-medium text-foreground">Для сторонней темы Sage</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">
          Требуемая интеграция — установка Core через Composer, classmap для app/UI/Components/,
          обнаружение провайдера Acorn, установка компонентов через wp acorn weblegko:add, импорт CSS Core
          и generated CSS с путями source для локальных компонентов, alias @weblegko-ui в Vite, вызов
          install(Alpine) из generated JS и записи Vite в layout. Добавляйте масштабирование или переключение
          темы только если вашему приложению они нужны.
        </p>
      </div>
    </div>
  </section>',
];
