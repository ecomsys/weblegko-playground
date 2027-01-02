<?php

return [
    'title' => 'Устранение неполадок',
    'description' => 'Практические проверки и исправления для установки, стилей, JavaScript, иконок и кешей Acorn.',
    'codeTitles' => [
        'troubleshooting.1' => 'Терминал',
        'troubleshooting.2' => 'Терминал (Playground)',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Быстрые диагностические команды</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Начните с этих проверок из каталога темы. В DDEV добавьте префикс
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ddev</code>
      к командам WP-CLI.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'troubleshooting.1\']" :code="$snippets[\'troubleshooting.1\']" />
  </section>

  <section class="space-y-4">
    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Компоненты не отрисовываются</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Симптомы: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::button&gt;</code>
        ничего не выводит, выбрасывает ошибку component-not-found или страница показывает тег буквально.
      </p>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Проверьте префикс тега. Префикс Blade — <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::</code>, записывается как <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::button&gt;</code>. Пишите <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;ui::button&gt;</code> только если используете синтаксис тега компонента Blade без префикса x- в другом контексте.</li>
        <li>Подтвердите, что пакет установлен и провайдер обнаружен: выполните <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer show weblegko/ui</code> и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn package:discover</code>.</li>
        <li>Очистите скомпилированные представления. Blade кеширует старые скомпилированные шаблоны после изменений пакета: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn view:clear</code>.</li>
        <li>В Playground удалите скомпилированные представления и закешированные файлы пакета, если команды недостаточно (смотрите команды в конце этой страницы).</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Ошибки пространства имён Blade</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Сообщения вроде «No hint path defined for [ui]» или «Unable to find component» означают, что
        пространство имён представлений <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui</code>
        не было зарегистрировано в текущем запросе.
      </p>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Проверьте, что провайдер загружен. В composer.json пакета должен быть
          <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">extra.acorn.providers</code>
          с <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Weblegko\\UI\\WeblegkoServiceProvider</code>.</li>
        <li>Запустите <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn package:discover</code>, затем <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn view:clear</code>.</li>
        <li>Проверьте автозагрузчик после изменения composer.json пакета или перемещения пакета: выполните <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer dump-autoload</code> в каталоге темы.</li>
        <li>Убедитесь, что устаревший кеш конфигурации не указывает на другой список провайдеров: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn config:clear</code>.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Service provider не загружается</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Провайдер регистрируется автоматически Acorn. Ручная регистрация провайдера в теме не входит
        в документированную настройку.
      </p>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Проверьте, что composer.json темы требует <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">roots/acorn ^6.0</code> и запускает post-autoload-dump скрипт Acorn.</li>
        <li>Проверьте, что <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">vendor/weblegko/ui/composer.json</code> содержит запись <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">extra.acorn.providers</code>.</li>
        <li>Выполните <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer dump-autoload</code> и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn package:discover</code>.</li>
        <li>Подтвердите, что Acorn работает: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn about</code> должен показать версии Acorn и Laravel. Если он падает, проблема в Acorn или bootstrap WordPress, а не в пакете.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Компонент не установлен</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Симптом: Blade сообщает, что не может найти компонент <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::button</code>,
        или класс <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">App\UI\Components\Button\Button</code> не найден.
      </p>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Установите компонент из Registry: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:add button</code>. Для компонента с зависимостями установите его сам, например <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:add dialog</code>.</li>
        <li>Проверьте наличие файлов в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code> и статус командой <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:status --check</code>.</li>
        <li>Убедитесь, что в composer.json темы есть classmap <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>; после ручных изменений выполните <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer dump-autoload</code> и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn view:clear</code>.</li>
        <li>Если Registry недоступен, проверьте <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">WEBLEGKO_UI_REGISTRY_URL</code> или локальный каталог Registry.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">CSS не применяется</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Симптомы: компоненты отрисовываются без стилей, иконки огромные или layout-классы не работают.
      </p>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Проверьте, что <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">resources/css/app.css</code> импортирует CSS Core <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">../../vendor/weblegko/ui/resources/css/weblegko-ui.css</code> и generated-файл <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">./weblegko-ui.generated.css</code>. Настройте относительный путь, если каталог vendor темы находится в другом месте.</li>
        <li>Проверьте пути <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;source</code> для локальных компонентов <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/**/*.{blade.php,php,js}</code>. Если generated-файл устарел, выполните <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:sync</code>.</li>
        <li>Подтвердите, что layout включает <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;vite([\'resources/css/app.css\'])</code> или соответствующие записи Vite.</li>
        <li>Пересоберите ассеты: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">npm run build</code>. В режиме разработки убедитесь, что Vite dev server запущен.</li>
        <li>Если браузер сообщает «Unable to locate file in Vite manifest», манифест продакшена отсутствует или устарел. Пересоберите ассеты и перезагрузите страницу.</li>
        <li>Если стили WordPress или theme.json переопределяют утилиты, проверьте порядок CSS и специфичность в браузере. В Playground импорт утилит Tailwind сделан без layer, чтобы он мог переопределять стили блоков WordPress.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">JavaScript не работает</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Симптомы: диалоги, меню, вкладки, переключатели или tooltip отрисовываются, но не открываются
        и не переключаются; консоль сообщает об ошибках Alpine или о неизвестном Alpine data-компоненте,
        таком как <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">uiDialog</code>.
      </p>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Проверьте, что <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">resources/js/app.js</code> импортирует <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">./weblegko-ui.generated.js</code> и вызывает <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">install(Alpine)</code> до <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Alpine.start()</code>.</li>
        <li>Убедитесь, что в Vite настроен alias <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;weblegko-ui</code> на <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">vendor/weblegko/ui/resources/js</code>, а в generated JS присутствует импорт нужного компонента (при необходимости выполните <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:sync</code>).</li>
        <li>Убедитесь, что Alpine установлен: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">npm install alpinejs</code>. Пакет не включает Alpine.</li>
        <li>Загружайте Alpine только один раз. Второй бандл Alpine на той же странице вызывает двойную инициализацию и data-ошибки.</li>
        <li>Пересоберите JS темы после изменения импортов: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">npm run build</code>.</li>
        <li>Откройте консоль браузера и прочитайте первую ошибку. Исправьте её до проверки других компонентов.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Иконки не появляются</h2>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Сверьте имя иконки с каталогом: используйте <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">arrow-right</code>, а не старое или неправильное имя. Откройте <a href="{{ \\App\\Support\\PlaygroundUrls::component(\'icon\') }}" class="font-medium text-foreground underline underline-offset-4">страницу Icon</a>, чтобы искать установленные имена.</li>
        <li>Проверьте префикс. Значения по умолчанию <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.icon.prefix</code> и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">blade-lucide-icons.prefix</code> должны оба быть <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">lucide</code>, если только вы не изменили оба.</li>
        <li>Проверьте, что Composer-пакеты присутствуют: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer show blade-ui-kit/blade-icons</code> и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer show mallardduck/blade-lucide-icons</code>.</li>
        <li>Очистите и пересоберите манифест иконок, если он устарел: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn icons:clear</code>, затем <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn icons:cache</code>.</li>
        <li>Компонент Icon возвращает пустую строку при ошибке. Если <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app.debug</code> включён, он выводит HTML-комментарий с причиной. Отсутствующая иконка обычно означает неправильное имя или отсутствующий SVG-помощник.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Конфликты классов Tailwind</h2>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Передавайте ваши классы через атрибут <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">class</code> компонента. Представления компонентов объединяют его с значениями по умолчанию с помощью tailwind-merge.</li>
        <li>Используйте тот же модификатор для классов состояния. Чтобы заменить <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">data-[side=right]:right-0</code>, передайте <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">data-[side=right]:right-4</code>.</li>
        <li>Проверьте, что класс присутствует в скомпилированном CSS. Классы, генерируемые только внутри значений конфигурации, могут потребовать дополнительный путь <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;source</code> или прямое вхождение в сканируемый файл.</li>
        <li>Проверьте порядок CSS. Более поздняя таблица стилей темы или плагина с большей специфичностью может переопределить утилиту.</li>
        <li>Не используйте переопределения с <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">!important</code> как первое решение; они затрудняют дальнейшую настройку.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Ошибки Acorn</h2>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Очистите закешированные файлы фреймворка и повторно запустите обнаружение: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn optimize:clear</code>, <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn package:discover</code>.</li>
        <li>Если не работают только представления, выполните <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn view:clear</code>.</li>
        <li>Если конфигурация закеширована и ведёт себя неожиданно, выполните <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn config:clear</code>.</li>
        <li>Прочитайте первое PHP-исключение в debug log WordPress или выводе Acorn. Сломанный Blade-шаблон или отсутствующий Composer-класс обычно называет точный файл.</li>
        <li>После обновления пакета выполните <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer dump-autoload</code>, если добавлялись или удалялись классы.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Проблемы после обновления</h2>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Обновите Composer, пересоберите ассеты Vite, затем очистите кеши Acorn в этом порядке.</li>
        <li>Для path-репозитория помните, что изменения кода появляются сразу через symlink, но изменения CSS и JS всё ещё требуют <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">npm run build</code>.</li>
        <li>Очищайте скомпилированные Blade-представления после изменений шаблонов: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn view:clear</code>. В Playground можно также удалить <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">web/app/cache/acorn/framework/views/*.php</code>.</li>
        <li>Проверьте манифест иконок после обновления зависимостей: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn icons:clear</code>, затем <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn icons:cache</code>.</li>
        <li>У пакета пока нет CHANGELOG. До его появления сравнивайте файлы пакета и страницы API Reference после обновления.</li>
      </ul>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Полная очистка кеша в Playground</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Playground хранит кеши Acorn в каталоге приложения Bedrock. Если WP-CLI недоступен или остаётся
      устаревший манифест провайдера, удалите файлы кеша вручную:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'troubleshooting.2\']" :code="$snippets[\'troubleshooting.2\']" />
  </section>',
];
