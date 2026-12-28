<?php

return [
    'codeTitles' => [
        'home.1' => 'Структура пакета',
        'home.2' => 'composer.json (тема)',
        'home.3' => 'Терминал',
        'home.4' => 'resources/css/app.css',
        'home.5' => 'resources/js/app.js',
        'home.6' => 'Blade',
    ],
    'body' => '<div class="space-y-10">
  <header class="space-y-4 border-b border-border pb-8">
    <div class="inline-flex items-center gap-2 rounded-full border border-border bg-muted/50 px-3 py-1 text-xs font-medium text-muted-foreground">
      <x-ui::icon name="book-open" class="size-3.5" />
      Документация
    </div>
    <div class="space-y-2">
      <h1 class="text-3xl font-semibold tracking-tight text-foreground sm:text-4xl">Weblegko UI</h1>
      <p class="max-w-3xl text-base leading-relaxed text-muted-foreground">
        Отдельный Composer-пакет с Blade UI-компонентами для WordPress, Roots Sage 11 и Acorn 6.
        Компоненты следуют дизайну, вариантам и поведению shadcn/ui, с PHP на сервере, Alpine.js
        для взаимодействия и Tailwind CSS 4 для стилизации. React не требуется.
      </p>
    </div>
    <div class="flex flex-wrap gap-2">
      <x-ui::button as="a" href="{{ \\App\\Support\\PlaygroundUrls::docs(\'installation\') }}">
        Установить пакет
        <x-ui::icon name="arrow-right" data-icon="inline-end" />
      </x-ui::button>
      <x-ui::button as="a" href="{{ \\App\\Support\\PlaygroundUrls::components() }}" variant="outline">
        Обзор компонентов
      </x-ui::button>
    </div>
    <div class="flex flex-wrap gap-2 text-xs text-muted-foreground">
      <span class="rounded-full border border-border bg-background px-2.5 py-1">PHP 8.4+</span>
      <span class="rounded-full border border-border bg-background px-2.5 py-1">Sage 11</span>
      <span class="rounded-full border border-border bg-background px-2.5 py-1">Acorn 6</span>
      <span class="rounded-full border border-border bg-background px-2.5 py-1">Tailwind CSS 4</span>
      <span class="rounded-full border border-border bg-background px-2.5 py-1">Alpine.js</span>
      <span class="rounded-full border border-border bg-background px-2.5 py-1">Composer</span>
    </div>
  </header>

  <section class="space-y-4">
    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Что такое Weblegko UI?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Weblegko UI — библиотека Blade-компонентов с именем Composer-пакета
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko/ui</code>
        и пространством имён
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Weblegko\\UI\\</code>.
        Используйте компоненты в Blade-шаблонах с префиксом
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::</code>, например
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::button&gt;</code>.
        Пакет предоставляет PHP-классы компонентов, Blade-шаблоны, CSS-дизайн-токены и модули Alpine.js.
        Service provider регистрирует пространство имён представлений
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui</code>,
        пространство имён Blade-компонентов и помощник Tailwind Merge.
      </p>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Библиотека предназначена для темы Roots Sage 11 на WordPress с Acorn 6. Она не включает Alpine.js,
        Tailwind CSS или Vite. Ваша тема предоставляет их, а документация показывает требуемую настройку.
      </p>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="component" class="size-4" />
          Серверный рендеринг Blade
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Компоненты отрисовываются на сервере в PHP. Имена классов объединяются с tailwind-merge-php до отправки HTML в браузер.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="sparkles" class="size-4" />
          API shadcn/ui
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Варианты, размеры, data-slot атрибуты, ARIA-роли и клавиатурные паттерны следуют компонентам shadcn/ui в reference-приложении.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="layers" class="size-4" />
          Tailwind Merge
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Передавайте собственные Tailwind-классы через class=. Конфликты разрешаются на сервере, поэтому более поздние классы переопределяют значения по умолчанию.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="accessibility" class="size-4" />
          Доступное поведение
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Диалоги, меню, вкладки, аккордеоны и popover включают обработку фокуса, закрытие по Escape и клавиатурную навигацию.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="moon" class="size-4" />
          Светлые и тёмные токены
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Дизайн-токены — CSS-переменные в oklch. Класс dark на элементе html переключает палитру.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="shapes" class="size-4" />
          Иконки Lucide
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Компонент иконок отрисовывает Lucide SVG на сервере через Blade Icons и mallardduck/blade-lucide-icons.</p>
      </div>
    </div>
  </section>

  <section class="space-y-4">
    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Архитектура</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Пакет содержит весь код библиотеки. Этот Playground — отдельное WordPress-приложение, которое
        устанавливает пакет через Composer и показывает документацию и демо компонентов.
      </p>
    </div>
    <x-playground.doc-code :title="$codeTitles[\'home.1\']" :code="$snippets[\'home.1\']" />
    <x-playground.note>
      Service provider обнаруживается Acorn через
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">extra.acorn.providers</code>
      в composer.json пакета. Он объединяет конфигурацию, регистрирует пространство имён представлений
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui</code>
      и Blade-компоненты, а также предоставляет макрос атрибутов
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">twMerge</code>.
      CSS и JavaScript импортируются из пути пакета через сборку Vite вашей темы.
    </x-playground.note>
  </section>

  <section class="space-y-4">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Для кого это подходит?</h2>
    <div class="grid gap-3 sm:grid-cols-2">
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="badge-check" class="size-4" />
          Подходит
        </div>
        <ul class="mt-2 space-y-1.5 text-sm leading-relaxed text-muted-foreground">
          <li>Проекты WordPress, построенные на Roots Sage 11 с Acorn 6.</li>
          <li>Темы, которые уже используют Tailwind CSS 4 и Vite.</li>
          <li>Команды, которым нужны компоненты в стиле shadcn/ui в Blade без React.</li>
          <li>Проекты, которым нужна серверная разметка и взаимодействие через Alpine.js.</li>
        </ul>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="circle-alert" class="size-4" />
          Пока не поддерживается
        </div>
        <ul class="mt-2 space-y-1.5 text-sm leading-relaxed text-muted-foreground">
          <li>Laravel. Адаптер для Laravel запланирован как отдельный этап.</li>
          <li>Классические темы WordPress без Sage и Acorn. Требуются провайдер, пространство имён Blade и настройка Vite выше.</li>
          <li>Проекты, не использующие Tailwind CSS 4. CSS библиотеки обрабатывается Tailwind и не поставляется как отдельный бандл.</li>
          <li>React-приложения. React используется только в папке reference-shadcn для сравнения.</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="space-y-4">
    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Быстрый старт</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Выполните эти шаги в теме Sage 11. Страницы Installation и Setup объясняют каждый шаг подробно.
      </p>
    </div>

    <div class="space-y-3">
      <h3 class="text-sm font-medium text-foreground">1. Добавьте пакет в тему</h3>
      <p class="text-sm leading-relaxed text-muted-foreground">
        Пакет пока не опубликован в Packagist. Добавьте его как локальный path-репозиторий в composer.json
        темы и требуйте dev-версию.
      </p>
      <x-playground.doc-code :title="$codeTitles[\'home.2\']" :code="$snippets[\'home.2\']" />
      <x-playground.doc-code :title="$codeTitles[\'home.3\']" :code="$snippets[\'home.3\']" />
    </div>

    <div class="space-y-3">
      <h3 class="text-sm font-medium text-foreground">2. Импортируйте CSS и JavaScript в Vite</h3>
      <x-playground.doc-code :title="$codeTitles[\'home.4\']" :code="$snippets[\'home.4\']" />
      <x-playground.doc-code :title="$codeTitles[\'home.5\']" :code="$snippets[\'home.5\']" />
    </div>

    <div class="space-y-3">
      <h3 class="text-sm font-medium text-foreground">3. Используйте компонент</h3>
      <x-playground.doc-code :title="$codeTitles[\'home.6\']" :code="$snippets[\'home.6\']" />
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Документация</h2>
    <div class="grid gap-3 sm:grid-cols-3">
      <a href="{{ \\App\\Support\\PlaygroundUrls::docs(\'introduction\') }}" class="group rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="book-open" class="size-4" />
          Начало работы
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Введение, установка, настройка Sage и первый компонент.</p>
        <div class="mt-3 flex flex-wrap gap-x-3 gap-y-1 text-xs text-muted-foreground">
          <span class="group-hover:text-foreground">Введение</span>
          <span class="group-hover:text-foreground">Установка</span>
          <span class="group-hover:text-foreground">Настройка</span>
          <span class="group-hover:text-foreground">Первый компонент</span>
        </div>
      </a>
      <a href="{{ \\App\\Support\\PlaygroundUrls::docs(\'styling\') }}" class="group rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="palette" class="size-4" />
          Руководства
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Стилизация, темизация, иконки, конфигурация, доступность и продакшен.</p>
        <div class="mt-3 flex flex-wrap gap-x-3 gap-y-1 text-xs text-muted-foreground">
          <span class="group-hover:text-foreground">Стилизация</span>
          <span class="group-hover:text-foreground">Темизация</span>
          <span class="group-hover:text-foreground">Иконки</span>
          <span class="group-hover:text-foreground">Конфигурация</span>
          <span class="group-hover:text-foreground">Доступность</span>
          <span class="group-hover:text-foreground">Продакшен</span>
          <span class="group-hover:text-foreground">Устранение неполадок</span>
          <span class="group-hover:text-foreground">FAQ</span>
        </div>
      </a>
      <a href="{{ \\App\\Support\\PlaygroundUrls::components() }}" class="group rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="component" class="size-4" />
          Компоненты
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Каталог всех компонентов. На странице каждого компонента есть примеры и API Reference.</p>
        <div class="mt-3 text-xs text-muted-foreground group-hover:text-foreground">Открыть каталог</div>
      </a>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Статус проекта</h2>
    <x-playground.note title="Активная разработка">
      Weblegko UI находится в активной разработке. Пакет пока не опубликован в Packagist, поэтому
      установка использует локальный Composer path-репозиторий. Playground содержит 68 страниц компонентов
      с демо и разделами API Reference. Поддержка Laravel недоступна. Скрипт масштабирования viewport
      и переключатель темы в этом Playground — примеры только для Playground; они не являются частью пакета.
    </x-playground.note>
  </section>
</div>',
];
