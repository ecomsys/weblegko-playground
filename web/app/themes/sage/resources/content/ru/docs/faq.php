<?php

return [
    'title' => 'Частые вопросы',
    'description' => 'Короткие ответы на частые вопросы об установке, поддержке стека и использовании компонентов.',
    'codeTitles' => [],
    'body' => '  <div class="space-y-6">
    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Поддерживается ли Laravel?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Нет. Пакет построен для WordPress с Roots Sage 11 и Acorn 6. Адаптер для Laravel запланирован как
        отдельный этап и сейчас недоступен.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Использует ли Weblegko UI React?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Нет. Библиотека и Playground не содержат React. Папка reference-shadcn — отдельный проект React,
        установленный только для изучения и сравнения поведения и разметки shadcn/ui.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Пакет есть в Packagist?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Пока нет. Единственная рабочая установка сегодня — локальный Composer path-репозиторий в
        composer.json темы. Тегов релиза и опубликованных версий нет. Смотрите Installation для текущих
        команд.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Включает ли пакет Alpine.js или Tailwind CSS?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Нет. Alpine.js, Tailwind CSS 4 и Vite устанавливаются и настраиваются в теме. Пакет предоставляет
        код компонентов, исходный CSS, дизайн-токены и модули Alpine; тема импортирует и собирает их.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Можно ли использовать без Vite?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Vite — проверенный способ сборки ассетов библиотеки. Пакет поставляет сырой CSS, обрабатываемый
        Tailwind 4, и ES-модули JavaScript, импортирующие друг друга; он не поставляет готовый отдельный
        CSS- или JS-бандл. Другой бандлер не документирован и не протестирован.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Можно ли использовать без Tailwind CSS 4?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Не по замыслу. Разметка компонентов использует утилиты Tailwind, а CSS пакета содержит директивы
        Tailwind, пользовательские варианты и пути source. Tailwind CSS 4 должен обрабатывать CSS.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Работает ли в обычной теме WordPress без Sage и Acorn?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Не поддерживается и не протестировано. Интеграция опирается на обнаружение пакетов Acorn,
        пространство имён Blade-представлений и настройку Vite в Sage. Обычная тема не предоставляет
        их автоматически.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Почему нет пропа asChild?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Blade API намеренно проще. Button и Badge принимают <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">href</code>
        или <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">as="a"</code>,
        чтобы отрисовать ссылку с теми же стилями. Другие компоненты используют слот триггера или обычную разметку.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Почему у Switch и Empty другие имена классов?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">switch</code> и
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">empty</code> — зарезервированные
        слова в PHP. Классы называются <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">SwitchControl</code>
        и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">EmptyState</code>, а
        Blade-алиасы сохраняют теги <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::switch&gt;</code>
        и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::empty&gt;</code>.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Как добавить новый вариант кнопки?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Опубликуйте конфиг с помощью <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn vendor:publish --tag=weblegko-ui-config</code>
        и добавьте записи в массивы <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">button.variants</code>
        или <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">button.sizes</code>.
        Ключ с тем же именем заменяет встроенные классы. Смотрите Configuration.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Сколько компонентов доступно?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Манифест компонентов Playground содержит 70 страниц компонентов, сгруппированных в Actions, Forms,
        Overlays, Menus, Navigation, Feedback, Layout, Data Display, Chat, Icons и «Дополнительные компоненты». Откройте
        <a href="{{ \App\Support\PlaygroundUrls::components() }}" class="font-medium text-foreground underline underline-offset-4">каталог компонентов</a>,
        чтобы увидеть все.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Можно ли заменить шаблон компонента собственным файлом?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Провайдер публикует только файл конфигурации. Представления компонентов загружаются из ресурсов
        пакета под пространством имён <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui</code>;
        документированного механизма публикации или переопределения представлений нет. Используйте атрибут
        class, CSS-переменные или варианты конфигурации для настройки компонентов.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Где документированы production-команды для иконок?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Blade Icons предоставляет <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn icons:cache</code>
        и <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn icons:clear</code>.
        Манифест необязателен и улучшает запуск в продакшене, избегая сканирования каталога иконок. Смотрите
        Icons и Production.
      </p>
    </section>
  </div>',
];
