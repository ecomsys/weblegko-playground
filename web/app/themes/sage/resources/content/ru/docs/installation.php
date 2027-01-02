<?php

return [
    'title' => 'Установка',
    'description' => 'Требования, установка через Composer и проверка установки для темы Sage 11.',
    'codeTitles' => [
        'installation.1' => 'composer.json (тема)',
        'installation.2' => 'Терминал',
        'installation.3' => 'Терминал',
        'installation.4' => 'Терминал',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Системные требования</h2>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Требование</th>
            <th class="px-3 py-2 font-medium">Версия</th>
            <th class="px-3 py-2 font-medium">Источник</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">PHP</td>
            <td class="px-3 py-2 text-muted-foreground">^8.4</td>
            <td class="px-3 py-2 text-muted-foreground">Указано в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui/composer.json</code>.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">WordPress</td>
            <td class="px-3 py-2 text-muted-foreground">Протестировано с 7.2</td>
            <td class="px-3 py-2 text-muted-foreground">Пакет не объявляет ограничение версии WordPress.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Roots Sage</td>
            <td class="px-3 py-2 text-muted-foreground">11</td>
            <td class="px-3 py-2 text-muted-foreground">Поддерживаемый стек темы.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Acorn</td>
            <td class="px-3 py-2 text-muted-foreground">^6.0</td>
            <td class="px-3 py-2 text-muted-foreground">Требуется composer.json темы Sage.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Composer</td>
            <td class="px-3 py-2 text-muted-foreground">2.x</td>
            <td class="px-3 py-2 text-muted-foreground">Устанавливает пакет и его зависимости.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Node.js</td>
            <td class="px-3 py-2 text-muted-foreground">&gt;=22.13.0</td>
            <td class="px-3 py-2 text-muted-foreground">Указано в package.json темы Playground для Vite.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Tailwind CSS</td>
            <td class="px-3 py-2 text-muted-foreground">^4.0.0</td>
            <td class="px-3 py-2 text-muted-foreground">С <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;tailwindcss/vite</code> в теме.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Vite</td>
            <td class="px-3 py-2 text-muted-foreground">^8.0.0</td>
            <td class="px-3 py-2 text-muted-foreground">Версия темы Playground. Тема собирает CSS и JS библиотеки.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Alpine.js</td>
            <td class="px-3 py-2 text-muted-foreground">^3.17.6</td>
            <td class="px-3 py-2 text-muted-foreground">Предоставляется темой. Пакет не включает Alpine.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Перед установкой</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      В проекте уже должна быть рабочая тема WordPress + Roots Sage 11 с Acorn 6. В composer.json темы
      должен требоваться <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">roots/acorn</code>,
      а в теме должны быть настроены Tailwind CSS 4, Alpine.js и Vite. Weblegko UI Core не устанавливает эти
      зависимости темы. Сами компоненты устанавливаются отдельно из Registry в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>.
    </p>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Core требует следующие Composer-библиотеки, и Composer устанавливает их автоматически:
    </p>
    <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">illuminate/support ^12.0 || ^13.0</code> и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">illuminate/view ^12.0 || ^13.0</code> — базовые классы, Blade-компоненты и представления.</li>
      <li><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">blade-ui-kit/blade-icons ^1.9</code> — помощник отрисовки SVG.</li>
      <li><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">mallardduck/blade-lucide-icons ^2.0</code> — набор иконок Lucide.</li>
      <li><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">tales-from-a-dev/tailwind-merge-php ^0.5</code> — объединение Tailwind-классов.</li>
    </ul>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Установка пакета</h2>
    <x-playground.note title="Текущий способ установки">
      Weblegko UI пока не опубликован в Packagist. Composer-пакет <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko/ui</code>
      содержит только Core: провайдер, runtime, CSS-токены, CLI и загрузчик Registry. Исходники компонентов
      поставляются отдельным GitHub Registry. Registry компонентов опубликован и по умолчанию Core использует
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">github:ecomsys/weblegko-registry@main</code>;
      локальный путь задаётся через
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">WEBLEGKO_UI_REGISTRY_URL</code>
      только для разработки и проверок.
      Опубликованной версии и тега VCS-репозитория Core ещё нет, поэтому обычный
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer require weblegko/ui</code>
      из Packagist не работает.
    </x-playground.note>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Добавьте расположение Core в раздел repositories composer.json темы и classmap для локальных
      компонентов <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>.
      Используйте абсолютный путь к папке, содержащей composer.json пакета (каталог
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui</code>).
      Опция symlink сохраняет связь Core с исходным каталогом во время разработки. Исходники компонентов
      в Composer-пакет не входят: их устанавливает CLI из Registry.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'installation.1\']" :code="$snippets[\'installation.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Запустите Composer внутри каталога темы Sage, затем установите нужные компоненты из Registry:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'installation.2\']" :code="$snippets[\'installation.2\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      В composer.json темы Playground также заданы
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">"minimum-stability": "dev"</code>
      и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">"prefer-stable": true</code>.
      Явное ограничение <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;dev</code>
      позволяет dev-версию этого пакета. Если позже вы установите Core из VCS-репозитория с тегом версии,
      замените path-репозиторий и используйте ограничение выпущенной версии. Команда
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko:add dialog</code>
      сама установит зависимости (<code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">button</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icon</code>) в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>,
      запишет lock и пересоберёт generated-файлы. Локальные файлы компонентов можно править; обновление Core
      через Composer их не перезаписывает.
    </p>
    <x-playground.note title="DDEV и symlink">
      Если проект работает в DDEV и тема использует symlinked path-репозиторий, смонтируйте каталог пакета
      в web-контейнер по тому же абсолютному пути. Иначе symlink внутри контейнера указывает на путь,
      которого не существует. Если используется локальный Registry, смонтируйте и его каталог.
      Playground использует для этого
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">.ddev/docker-compose.weblegko-ui.yaml</code>.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Проверка установки</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Проверьте, что Composer установил Core, локальные компоненты лежат в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>,
      а generated-файлы соответствуют lock-файлу. Используйте
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn</code> через WP-CLI;
      в DDEV добавьте префикс <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ddev</code>.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'installation.3\']" :code="$snippets[\'installation.3\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Если провайдер установлен после того, как Acorn закешировал манифест пакетов, обновите обнаружение
      пакетов и очистите скомпилированные представления:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'installation.4\']" :code="$snippets[\'installation.4\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Затем подключите CSS Core, generated CSS и JavaScript в сборку Vite вашей темы. Руководство Setup
      показывает точные импорты, alias <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">@weblegko-ui</code>
      и поведение service provider.
    </p>
    <div class="flex flex-wrap gap-2">
      <x-ui::button as="a" href="{{ \\App\\Support\\PlaygroundUrls::docs(\'setup\') }}" variant="outline">
        Перейти к Setup
        <x-ui::icon name="arrow-right" data-icon="inline-end" />
      </x-ui::button>
    </div>
  </section>',
];
