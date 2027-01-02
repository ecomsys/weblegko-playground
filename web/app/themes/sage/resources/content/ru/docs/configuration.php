<?php

return [
    'title' => 'Конфигурация',
    'description' => 'Файл конфигурации пакета, все доступные ключи, публикация и реальные механизмы настройки.',
    'codeTitles' => [
        'configuration.1' => 'Терминал',
        'configuration.2' => 'Терминал',
        'configuration.3' => 'config/weblegko-ui.php',
        'configuration.4' => 'Blade',
        'configuration.5' => 'resources/css/app.css',
        'configuration.6' => 'config/weblegko-ui.php',
        'configuration.7' => 'config/weblegko-ui.php',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Файл конфигурации</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Конфигурация пакета находится в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui/config/weblegko-ui.php</code>.
      Service provider объединяет её в конфигурацию приложения под ключом
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui</code>
      с помощью <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">mergeConfigFrom()</code>.
      Значения по умолчанию небольшие и охватывают дополнительные варианты, префикс иконок и группы классов
      tailwind-merge.
    </p>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[40rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Ключ</th>
            <th class="px-3 py-2 font-medium">По умолчанию</th>
            <th class="px-3 py-2 font-medium">Используется</th>
            <th class="px-3 py-2 font-medium">Эффект</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">button.variants</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">Button</td>
            <td class="px-3 py-2 text-muted-foreground">Добавляет или заменяет классы вариантов. Встроенные ключи: default, outline, secondary, ghost, destructive, link.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">button.sizes</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">Button</td>
            <td class="px-3 py-2 text-muted-foreground">Добавляет или заменяет классы размеров. Встроенные ключи: default, xs, sm, lg, icon, icon-xs, icon-sm, icon-lg.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">badge.variants</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">Badge</td>
            <td class="px-3 py-2 text-muted-foreground">Добавляет или заменяет классы вариантов Badge. Встроенные ключи: default, secondary, destructive, outline, ghost, link.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">alert.variants</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">Alert</td>
            <td class="px-3 py-2 text-muted-foreground">Добавляет или заменяет классы вариантов Alert. Встроенные ключи: default, destructive.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">toggle.variants</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">Toggle</td>
            <td class="px-3 py-2 text-muted-foreground">Добавляет или заменяет классы вариантов Toggle. Встроенные ключи: default, outline.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">toggle.sizes</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">Toggle</td>
            <td class="px-3 py-2 text-muted-foreground">Добавляет или заменяет классы размеров Toggle. Встроенные ключи: default, sm, lg.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">icon.prefix</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">\'lucide\'</code></td>
            <td class="px-3 py-2 text-muted-foreground">Icon</td>
            <td class="px-3 py-2 text-muted-foreground">Префикс, добавляемый к имени иконки перед передачей в svg(). Должен совпадать с префиксом набора Lucide.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">class_groups</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">ClassNames</td>
            <td class="px-3 py-2 text-muted-foreground">Дополнительные группы классов tailwind-merge в формате конфигурации tailwind-merge.</td>
          </tr>
        </tbody>
      </table>
    </div>
    <x-playground.note>
      Точный массив конфигурации в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">config/weblegko-ui.php</code>
      также упоминает, что дополнительные классы объединяются поверх встроенных значений по умолчанию. Это
      происходит в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Component::resolveVariant()</code>
      с <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">array_merge($defaults, $custom)</code>,
      поэтому пользовательский ключ с тем же именем заменяет встроенные классы для этого варианта или размера.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Публикация конфигурации</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Провайдер публикует только файл конфигурации с тегом
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui-config</code>.
      Запустите команду публикации в проекте Sage:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.1\']" :code="$snippets[\'configuration.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Файл копируется в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">config/weblegko-ui.php</code>
      вашей темы. Редактируйте эту копию. Если конфигурация закеширована в продакшене, очистите её и
      пересоберите:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.2\']" :code="$snippets[\'configuration.2\']" />
    <x-playground.note title="CSS и JavaScript не публикуются">
      У провайдера нет тега публикации ассетов для CSS или JS. Core CSS и runtime тема импортирует из
      Composer-пакета через Vite; не редактируйте файлы в vendor. Установленные компоненты находятся в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>,
      и их Blade, CSS и JS можно редактировать напрямую. Generated-файлы пересобираются командой
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:sync</code>.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Добавление собственных вариантов</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Расширьте Button фирменным вариантом и дополнительным размером xl в опубликованном конфиге:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.3\']" :code="$snippets[\'configuration.3\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Используйте новые имена в Blade:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.4\']" :code="$snippets[\'configuration.4\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Tailwind сканирует файлы темы во время сборки Vite. Если вы добавили вариант в конфиг и его классы
      не появляются в скомпилированном CSS, добавьте путь конфига темы в пути source Tailwind:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.5\']" :code="$snippets[\'configuration.5\']" />
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Конфигурация префикса иконок</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Компонент Icon использует <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icon.prefix</code>
      для построения SVG-имени, передаваемого в Blade Icons. У набора Lucide есть собственный префикс в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">config/blade-lucide-icons.php</code>,
      по умолчанию <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">lucide</code>.
      Меняйте оба значения вместе, если переименовываете префикс набора. Имена файлов иконок берутся из
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">mallardduck/blade-lucide-icons</code>.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.6\']" :code="$snippets[\'configuration.6\']" />
    <x-playground.note>
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icon.prefix</code> — единственная
      настройка иконок в конфигурации пакета. Ключ <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icon.set</code>
      был удалён, потому что компонент Icon никогда его не читал.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Группы классов Tailwind Merge</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Помощник имён классов принимает дополнительные группы tailwind-merge через
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">class_groups</code>.
      Значение использует формат конфигурации tailwind-merge:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.7\']" :code="$snippets[\'configuration.7\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Это указывает merger-у, что <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">my-size-sm</code>
      и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">my-size-lg</code>
      принадлежат одной группе, поэтому более поздний класс заменяет более ранний.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Другие механизмы настройки</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>CSS-переменные в теме для цветов, радиуса и поверхностей. Смотрите Styling и Theming.</li>
      <li>Атрибут class на любом компоненте для разовых переопределений Tailwind.</li>
      <li>Файлы конфигурации Blade Icons для импортируемых наборов иконок. Они принадлежат пакетам иконок, а не Weblegko UI.</li>
      <li>Пути source Tailwind и точки входа Vite в теме для сборки CSS и JS библиотеки вместе с вашим приложением.</li>
      <li>Разметка темы и JavaScript для переключения тёмной темы и необязательного масштабирования viewport.</li>
    </ul>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Нет runtime-объекта конфигурации JavaScript и отдельного файла конфигурации темы. Поведение на этапе
      сборки контролируется Blade-шаблонами, CSS-токенами и Alpine-модулями, импортируемыми из пакета.
    </p>
  </section>',
];
