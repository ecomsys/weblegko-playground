<?php

return [
    'title' => 'Иконки',
    'description' => 'Отрисовка иконок Lucide через x-ui::icon, Blade Icons и кеширование иконок в продакшене.',
    'codeTitles' => [
        'icons.1' => 'Blade',
        'icons.2' => 'Blade',
        'icons.3' => 'Терминал',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Blade Icons и Lucide</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI использует две Composer-зависимости для иконок:
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">blade-ui-kit/blade-icons</code>
      предоставляет SVG-помощник и наборы иконок, а
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">mallardduck/blade-lucide-icons</code>
      добавляет набор Lucide. Обе устанавливаются автоматически вместе с пакетом.
    </p>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Playground публикует конфиг Blade Icons с
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">components.disabled = true</code>,
      поэтому Blade Icons не регистрирует один Blade-компонент для каждой иконки в наборе. Помощник
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">svg()</code>
      по-прежнему работает. Weblegko UI отрисовывает иконки через собственный адаптер
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">x-ui::icon</code>.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'icons.1\']" :code="$snippets[\'icons.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Передавайте имя Lucide в kebab-case. Компонент применяет
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Str::kebab()</code>
      к имени и добавляет настроенный префикс, по умолчанию
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">lucide</code>.
      Имя с уже имеющимся префиксом, например <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">lucide-arrow-right</code>,
      не префиксируется дважды. Используйте
      <a href="{{ \\App\\Support\\PlaygroundUrls::component(\'icon\') }}" class="font-medium text-foreground underline underline-offset-4">страницу компонента Icon</a>,
      чтобы искать установленный каталог Lucide.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">API x-ui::icon</h2>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Проп или атрибут</th>
            <th class="px-3 py-2 font-medium">Тип</th>
            <th class="px-3 py-2 font-medium">По умолчанию</th>
            <th class="px-3 py-2 font-medium">Поведение</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">name</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">string</td>
            <td class="px-3 py-2 text-muted-foreground">обязательно</td>
            <td class="px-3 py-2 text-muted-foreground">Имя иконки Lucide. CamelCase или kebab-case преобразуется через Str::kebab().</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">class</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">string</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">size-4</td>
            <td class="px-3 py-2 text-muted-foreground">Объединяется с пропом size и с любым атрибутом class с помощью Tailwind Merge.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">size</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">string|null</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">null</td>
            <td class="px-3 py-2 text-muted-foreground">Добавляет класс size-{value}; например size="5" даёт size-5.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">strokeWidth</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">string|null</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">null</td>
            <td class="px-3 py-2 text-muted-foreground">Устанавливает атрибут SVG stroke-width, если он ещё не задан.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">aria-label, title</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">string</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">—</td>
            <td class="px-3 py-2 text-muted-foreground">Непустая метка или title делают иконку доступной и устанавливают aria-hidden="false", если только вы явно не задали aria-hidden.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">aria-hidden</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">boolean|string</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">true</td>
            <td class="px-3 py-2 text-muted-foreground">По умолчанию aria-hidden="true", если не задана метка или title. Передайте явно, чтобы переопределить.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Размеры и доступность</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Иконки используют viewBox 24 на 24 и масштабируются утилитами размера Tailwind. Используйте классы
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">size-*</code>
      вместо атрибутов width и height. Декоративные иконки внутри кнопки с меткой должны оставаться
      скрытыми от вспомогательных технологий. Кнопке только с иконкой нужно доступное имя на самой кнопке:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'icons.2\']" :code="$snippets[\'icons.2\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Когда имя иконки не найдено или SVG-помощник недоступен, компонент возвращает пустую строку
      в продакшене. Если <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app.debug</code>
      включён, он возвращает HTML-комментарий с диагностическим сообщением вместо выброса исключения.
      Проверьте исходный код страницы или debug-комментарий, если иконка отсутствует.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Конфигурация и кеширование иконок</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Префикс иконок в Weblegko UI берётся из
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">config/weblegko-ui.php</code>
      в разделе <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icon.prefix</code>,
      по умолчанию <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">lucide</code>.
      Он должен совпадать с префиксом набора Lucide в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">config/blade-lucide-icons.php</code>,
      который тоже по умолчанию <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">lucide</code>.
    </p>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Blade Icons по умолчанию сканирует каталоги иконок. В продакшене можно сгенерировать манифест один раз
      после развёртывания, чтобы избежать сканирования каталогов при запросах:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'icons.3\']" :code="$snippets[\'icons.3\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icons:cache</code>
      записывает манифест Blade Icons. <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icons:clear</code>
      удаляет его. Обе команды предоставляются Blade Icons через Acorn и необязательны; отрисовка работает
      и без кешированного манифеста. Пересобирайте его при изменении установленных пакетов иконок.
    </p>
  </section>',
];
