<?php

return [
    'title' => 'Темизация',
    'description' => 'Светлая и тёмная палитры, брендовые цвета, радиус и переключатель темы в теме Sage.',
    'codeTitles' => [
        'theming.1' => 'HTML',
        'theming.2' => 'До стилей (layouts/app.blade.php)',
        'theming.3' => 'Обработчик переключения (resources/js/app.js)',
        'theming.4' => 'resources/css/app.css',
        'theming.5' => 'config/weblegko-ui.php',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Светлая и тёмная темы</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI поставляет две палитры в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.css</code>:
      светлые значения в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">:root</code>
      и тёмные значения в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">.dark</code>.
      Библиотека определяет пользовательский вариант <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">dark</code>
      как <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&:is(.dark *)</code>,
      поэтому тёмные utility-классы применяются к элементам внутри предка с классом
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">dark</code>.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'theming.1\']" :code="$snippets[\'theming.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Библиотека не включает переключатель темы и не читает
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">prefers-color-scheme</code>
      автоматически. Ваша тема решает, когда добавлять или удалять класс
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">dark</code>.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Переключатель темы в Playground</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Playground хранит выбор в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">localStorage</code>
      под ключом <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">playground-theme</code>.
      Небольшой inline-скрипт восстанавливает класс до отрисовки страницы, а кнопка в шапке переключает его.
      Это пример только для Playground; пакет его не поставляет.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'theming.2\']" :code="$snippets[\'theming.2\']" />
    <x-playground.doc-code :title="$codeTitles[\'theming.3\']" :code="$snippets[\'theming.3\']" />
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Настройка цветов и радиуса</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Переопределите CSS-переменные после импорта библиотеки в CSS вашей темы. Задавайте и
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">:root</code>,
      и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">.dark</code>,
      когда изменение должно работать в обеих палитрах.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'theming.4\']" :code="$snippets[\'theming.4\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Компоненты читают цвета только через токены, поэтому переопределение токена меняет все компоненты сразу.
      Шкала радиуса выводится из <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">--radius</code>.
      Чтобы изменить только один компонент, передайте Tailwind-класс (например
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">class="bg-emerald-600"</code>)
      или добавьте именованный вариант в конфигурацию пакета.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Варианты компонентов и тёмная тема</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Встроенные варианты включают классы тёмной темы там, где нужно. Палитра по умолчанию использует нейтральные цвета и
      один основной цвет; тёмная палитра переворачивает цвета поверхностей и корректирует primary и ring.
      Если вы добавляете пользовательский вариант в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">config/weblegko-ui.php</code>,
      включите классы тёмной темы с помощью варианта Tailwind
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">dark:</code>:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'theming.5\']" :code="$snippets[\'theming.5\']" />
    <x-playground.note>
      Полный список переменных и значения по умолчанию находятся в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui/resources/css/weblegko-ui.css</code>.
      Меняйте токены там, переопределяя их в CSS темы; не редактируйте файлы в vendor.
    </x-playground.note>
  </section>',
];
