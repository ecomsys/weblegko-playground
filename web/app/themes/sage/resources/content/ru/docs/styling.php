<?php

return [
    'title' => 'Стилизация',
    'description' => 'Интеграция Tailwind CSS 4, CSS-переменные, объединение классов и размеры на основе rem.',
    'codeTitles' => [
        'styling.1' => 'resources/css/app.css',
        'styling.2' => 'resources/css/app.css',
        'styling.3' => 'PHP-помощники',
        'styling.4' => 'config/weblegko-ui.php',
        'styling.5' => 'layouts/app.blade.php — скрипт масштабирования Playground',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Tailwind CSS 4</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI построен для Tailwind CSS 4. Пакет поставляет сырой CSS и Blade-шаблоны с утилитами
      Tailwind. Ваша тема запускает Tailwind через Vite и компилирует только классы, которые Tailwind
      находит в сканируемых файлах. Требуемая последовательность импорта:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'styling.1\']" :code="$snippets[\'styling.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Держите импорт библиотеки после основных импортов Tailwind. Строки
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;source</code>
      указывают Tailwind сканировать шаблоны пакета, PHP-классы компонентов и JavaScript-модули.
      CSS пакета также содержит собственные пути source, но добавление явных путей в теме — документированная
      настройка, используемая Playground.
    </p>
    <x-playground.note title="Почему сырые файлы?">
      Пакет не публикует скомпилированный CSS-бандл. Он компилируется вместе со стилями темы через Vite
      и Tailwind CSS 4, что позволяет токенам темы, плагинам и пользовательским утилитам использовать
      одну сборку.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">CSS-переменные и дизайн-токены</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.css</code>
      определяет палитру в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">:root</code>
      и переопределяет её в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">.dark</code>.
      Значения объявляются с помощью <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">oklch()</code>.
      Блок <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;theme inline</code>
      связывает их с утилитами Tailwind, такими как
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">bg-background</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">text-foreground</code> и
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">bg-primary</code>.
    </p>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Токен</th>
            <th class="px-3 py-2 font-medium">Используется для</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--background, --foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Фон страницы и основной цвет текста.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--card, --card-foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Поверхности карточек и текст на карточках.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--popover, --popover-foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Popover, меню, диалоги и плавающие панели.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--primary, --primary-foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Основные действия и заполненные элементы управления.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--secondary, --secondary-foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Второстепенные действия и поверхности.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--muted, --muted-foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Приглушённые фоны, примечания, отключённый и вспомогательный текст.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--accent, --accent-foreground</td>
            <td class="px-3 py-2 text-muted-foreground">Поверхности при наведении и выбранных состояниях.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--destructive</td>
            <td class="px-3 py-2 text-muted-foreground">Деструктивные действия, невалидные состояния и сообщения об ошибках.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--border, --input, --ring</td>
            <td class="px-3 py-2 text-muted-foreground">Рамки, рамки элементов формы и кольца фокуса.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--chart-1 … --chart-5</td>
            <td class="px-3 py-2 text-muted-foreground">Цвета серий графиков.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--radius</td>
            <td class="px-3 py-2 text-muted-foreground">Базовый радиус. Шкала радиусов вычисляется из него.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">--sidebar-*</td>
            <td class="px-3 py-2 text-muted-foreground">Токены фона, рамок, акцента, основного цвета и кольца sidebar.</td>
          </tr>
        </tbody>
      </table>
    </div>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Радиус по умолчанию <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">0.625rem</code>.
      Тема вычисляет <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">--radius-sm</code>
      через <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">--radius-4xl</code>
      с коэффициентами базовой переменной, поэтому изменение одного значения обновляет все радиусы компонентов.
      Для настройки цветов переопределите переменные в собственном CSS после импорта библиотеки:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'styling.2\']" :code="$snippets[\'styling.2\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Поскольку цветовые утилиты используют CSS-переменные через
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;theme inline</code>,
      компоненты, использующие <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">bg-primary</code>
      или <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">text-primary</code>,
      обновляются автоматически. Смотрите Theming для настройки тёмной темы и рекомендаций по палитре.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Tailwind Merge</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Каждый компонент объединяет свои классы по умолчанию с пользовательским атрибутом
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">class</code>
      через <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">tales-from-a-dev/tailwind-merge-php</code>.
      Объединение следует группам классов Tailwind:
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">size-4</code>
      с <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">size-6</code> становится
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">size-6</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">px-2.5</code> с
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">px-8</code> становится
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">px-8</code>.
      Модификаторы, произвольные значения и state-варианты поддерживаются.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'styling.3\']" :code="$snippets[\'styling.3\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Добавляйте пользовательские группы классов в конфигурацию пакета, если в проекте есть
      нестандартные утилиты:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'styling.4\']" :code="$snippets[\'styling.4\']" />
    <x-playground.note>
      Когда класс генерируется только из конфигурации, Tailwind может не увидеть его при сканировании.
      Добавьте путь конфига в список <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;source</code>
      темы или запишите класс прямо в Blade/PHP-файл, если он отсутствует в скомпилированном CSS.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Масштабирование rem</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Компоненты используют rem-основанные утилиты Tailwind. Чтобы масштабировать весь интерфейс
      в зависимости от viewport, layout Playground содержит скрипт, который задаёт корневой
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">font-size</code>
      на широких экранах. Скрипт использует <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">BASE_FONT: 16</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">BREAKPOINT: 1440</code>
      и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">DESIGN_WIDTH: 1440</code>:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'styling.5\']" :code="$snippets[\'styling.5\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Этот скрипт — пример Playground, а не функция пакета. Чтобы сохранить выравнивание при изменении
      корневого font-size, <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.css</code>
      также определяет rem-версии распространённых 1px-утилит:
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">border</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">outline</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ring-1</code>–<code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ring-3</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">h-px</code> и
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">w-px</code>.
      Позиционер плавающего слоя читает корневой font-size для смещений tooltip. Избегайте фиксированных
      пиксельных значений в пользовательских классах интерфейса, если ваш проект использует масштабирование
      корневого font-size.
    </p>
  </section>',
];
