<?php

return [
    'title' => 'Введение',
    'description' => 'Что такое Weblegko UI, что он предоставляет и какие проекты поддерживает сейчас.',
    'codeTitles' => [
        'introduction.1' => 'Первый компонент',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Что такое Weblegko UI?</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI — отдельный Composer-пакет с именем
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko/ui</code>
      и PHP-пространством имён
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Weblegko\\UI\\</code>.
      Core предоставляет инфраструктуру для Blade UI-компонентов в проектах WordPress на Roots Sage 11 и Acorn 6,
      а исходники компонентов устанавливаются из отдельного Registry в тему. Компоненты следуют дизайну,
      вариантам, соглашениям о разметке и поведению
      <a href="https://ui.shadcn.com" class="font-medium text-foreground underline underline-offset-4">shadcn/ui</a>.
    </p>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Core содержит провайдер, CSS-дизайн-токены, runtime Alpine.js, CLI и загрузчик Registry. Установленные
      компоненты (PHP-классы, Blade-шаблоны, CSS и JS) находятся в
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>
      и принадлежат проекту. Библиотека не использует React. React появляется только в папке reference-shadcn
      репозитория, которая используется для сравнения во время разработки.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'introduction.1\']" :code="$snippets[\'introduction.1\']" />
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Назначение и преимущества</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>Серверный рендеринг. PHP собирает разметку, а браузер получает готовый HTML с уже объединёнными классами компонентов.</li>
      <li>Знакомый API. Компоненты используют <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">variant</code>, <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">size</code>, <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">class</code> и подкомпоненты как в shadcn/ui.</li>
      <li>Предсказуемое объединение классов. Помощник Tailwind Merge удаляет конфликтующие классы до рендеринга, поэтому ваш класс применяется последним.</li>
      <li>Общие дизайн-токены. Цвета, радиусы и поверхности берутся из CSS-переменных, есть светлая и тёмная палитры.</li>
      <li>Интерактивные модули. Диалоги, меню, вкладки, аккордеоны, popover, tooltip и pickers включают поведение Alpine.js, обработку фокуса и управление с клавиатуры.</li>
      <li>Иконки Lucide. Компонент иконок отрисовывает inline-SVG на сервере через Blade Icons.</li>
      <li>Простая установка. Composer устанавливает пакет, а Acorn автоматически обнаруживает service provider.</li>
    </ul>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Технологии и архитектура</h2>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Слой</th>
            <th class="px-3 py-2 font-medium">Технология</th>
            <th class="px-3 py-2 font-medium">Роль</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Среда выполнения</td>
            <td class="px-3 py-2 text-muted-foreground">PHP 8.4+, WordPress, Roots Sage 11, Acorn 6</td>
            <td class="px-3 py-2 text-muted-foreground">Запускает service provider, компилятор Blade и классы компонентов.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Шаблоны</td>
            <td class="px-3 py-2 text-muted-foreground">Blade</td>
            <td class="px-3 py-2 text-muted-foreground">Отрисовывает компоненты через пространство имён <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui</code>.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Стилизация</td>
            <td class="px-3 py-2 text-muted-foreground">Tailwind CSS 4, tw-animate.css</td>
            <td class="px-3 py-2 text-muted-foreground">Компилирует утилиты и CSS-токены. Сборку Tailwind предоставляет тема.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Взаимодействие</td>
            <td class="px-3 py-2 text-muted-foreground">Alpine.js, Vanilla JavaScript</td>
            <td class="px-3 py-2 text-muted-foreground">Состояние, фокус и поведение клавиатуры. Alpine предоставляет тема.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Объединение классов</td>
            <td class="px-3 py-2 text-muted-foreground">tales-from-a-dev/tailwind-merge-php</td>
            <td class="px-3 py-2 text-muted-foreground">Объединяет классы по умолчанию и пользовательские Tailwind-классы на сервере.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Иконки</td>
            <td class="px-3 py-2 text-muted-foreground">blade-ui-kit/blade-icons, mallardduck/blade-lucide-icons</td>
            <td class="px-3 py-2 text-muted-foreground">Загружает SVG-файлы Lucide и отрисовывает их через <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">x-ui::icon</code>.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Ассеты</td>
            <td class="px-3 py-2 text-muted-foreground">Vite, Composer</td>
            <td class="px-3 py-2 text-muted-foreground">Vite собирает CSS и JavaScript темы, импортирующие файлы библиотеки. Composer устанавливает пакет.</td>
          </tr>
        </tbody>
      </table>
    </div>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Компоненты отрисовываются на сервере с помощью Blade. Alpine.js подключается только там, где нужно
      состояние, а статические компоненты не имеют JS. Core не поставляет готовый бандл: тема импортирует
      CSS и runtime Core, generated-файлы и локальные компоненты через Vite.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Подходящие проекты</h2>
    <div class="grid gap-3 sm:grid-cols-2">
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <p class="text-sm font-medium text-foreground">Поддерживается сейчас</p>
        <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
          <li>WordPress с Roots Sage 11 и Acorn 6.</li>
          <li>Тема с Tailwind CSS 4, Vite и Alpine.js.</li>
          <li>PHP 8.4 или новее.</li>
          <li>Проекты, которым нужны Blade-компоненты с API в стиле shadcn/ui.</li>
        </ul>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <p class="text-sm font-medium text-foreground">Не поддерживается или не протестировано</p>
        <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
          <li>Laravel. Отдельный адаптер запланирован.</li>
          <li>Обычные темы WordPress без Sage и Acorn.</li>
          <li>Проекты без Tailwind CSS 4 или Vite.</li>
          <li>React-приложения. React есть только в reference-shadcn.</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Текущий статус</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI находится в активной разработке. Playground в этом проекте содержит 99 страниц
      компонентов, каждая с примерами и API Reference. Компоненты, отмеченные как проверенные,
      были проверены в реальном WordPress Playground в браузере: рендер, взаимодействие, управление
      с клавиатуры, светлая и тёмная темы и консоль браузера.
    </p>
    <x-playground.note title="Перед публикацией">
      Core пока не опубликован в Packagist и не имеет тегов релиза VCS, поэтому установка Core использует
      локальный Composer path-репозиторий. Registry компонентов опубликован по умолчанию по адресу
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">github:ecomsys/weblegko-registry@main</code>;
      локальный путь задаётся через
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">WEBLEGKO_UI_REGISTRY_URL</code>
      только для разработки и проверок.
      Смотрите руководство Installation для доступных шагов и Production для текущих ограничений развёртывания.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Куда дальше</h2>
    <div class="grid gap-3 sm:grid-cols-2">
      <a href="{{ \\App\\Support\\PlaygroundUrls::components() }}" class="rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <p class="text-sm font-medium text-foreground">Каталог компонентов</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">Просмотрите все 99 компонентов и откройте API Reference каждого.</p>
      </a>
      <a href="{{ \\App\\Support\\PlaygroundUrls::docs(\'installation\') }}" class="rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <p class="text-sm font-medium text-foreground">Установка</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">Проверьте требования и добавьте пакет в тему Sage 11.</p>
      </a>
    </div>
  </section>',
];
