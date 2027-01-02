<?php

return [
    'title' => 'Первый компонент',
    'description' => 'Использование Blade-компонента, передача атрибутов, композиция вложенных компонентов и привязка PHP-значений.',
    'codeTitles' => [
        'first-component.1' => 'Blade',
        'first-component.2' => 'Blade',
        'first-component.3' => 'Blade — слот по умолчанию',
        'first-component.4' => 'app/UI/Components/Panel/panel.blade.php',
        'first-component.5' => 'Blade — именованные и слот по умолчанию',
        'first-component.6' => 'Blade',
        'first-component.7' => 'Blade',
        'first-component.8' => 'Blade — состояние Alpine',
        'first-component.9' => 'Blade',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Ваш первый интерфейс</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      После подключения Core и ассетов установите нужный компонент из Registry, например
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:add button</code>,
      и используйте его в Blade-шаблоне с префиксом
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::</code>.
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::button&gt;</code>
      соответствует локальному классу <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">App\\UI\\Components\\Button\\Button</code>
      и шаблону <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/Button/button.blade.php</code>.
    </p>
    <div class="rounded-xl border border-border bg-background p-4">
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::button>Сохранить изменения</x-ui::button>
        <x-ui::button variant="outline" size="sm">Отмена</x-ui::button>
        <x-ui::button variant="ghost">Сбросить</x-ui::button>
      </div>
    </div>
    <x-playground.doc-code :title="$codeTitles[\'first-component.1\']" :code="$snippets[\'first-component.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Подкомпоненты тоже используют kebab-case. Например,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::dialog-trigger&gt;</code>
      соответствует <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">App\\UI\\Components\\Dialog\\DialogTrigger</code>
      (установите Dialog командой <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:add dialog</code>).
      Два компонента используют алиасы, потому что их имена — зарезервированные слова в PHP:
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::switch&gt;</code>
      использует класс <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">SwitchControl</code>, а
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::empty&gt;</code>
      использует <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">EmptyState</code>.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Передача атрибутов</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Пропсы компонента, перечисленные в API Reference, передаются как атрибуты. Все остальные HTML-атрибуты,
      включая <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">id</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">name</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">disabled</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">aria-*</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">data-*</code>,
      Alpine-директивы <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">x-*</code>
      и атрибуты форм, передаются корневому элементу.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'first-component.2\']" :code="$snippets[\'first-component.2\']" />
    <x-playground.note>
      У Weblegko UI нет пропа <code>asChild</code>. Button и Badge принимают
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">href</code> или
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">as="a"</code>,
      чтобы отрисовать ссылку вместо кнопки. Для других компонентов поместите стилизованную ссылку в слот
      триггера или соберите разметку с классами компонента. Проверяйте объявленные пропсы в API Reference
      каждого компонента.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Слоты</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Все компоненты библиотеки принимают слот по умолчанию через анонимный слот
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#123;&#123; $slot &#125;&#125;</code>
      внутри своего Blade-шаблона. Содержимое передаётся прямо между открывающим и закрывающим тегами.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'first-component.3\']" :code="$snippets[\'first-component.3\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Компоненты Weblegko UI не объявляют именованные слоты. Структура внутри компонента строится из
      явных подкомпонентов, таких как <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">x-ui::dialog-header</code>
      или <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">x-ui::card-content</code>.
      Именованные слоты по-прежнему доступны в Blade, когда вы создаёте собственный компонент-обёртку:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'first-component.4\']" :code="$snippets[\'first-component.4\']" />
    <x-playground.doc-code :title="$codeTitles[\'first-component.5\']" :code="$snippets[\'first-component.5\']" />
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Вложенные компоненты</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Интерактивные компоненты компонуются из подкомпонентов. Родитель хранит общее состояние, а дочерние
      передают ему события. Этот пример строит полный диалог с заголовком, футером, действием закрытия
      и основным действием:
    </p>
    <div class="flex flex-wrap gap-2">
      <x-ui::dialog>
        <x-ui::dialog-trigger>Открыть диалог</x-ui::dialog-trigger>
        <x-ui::dialog-content>
          <x-ui::dialog-header>
            <x-ui::dialog-title>Редактировать профиль</x-ui::dialog-title>
            <x-ui::dialog-description>Внесите изменения и сохраните, когда закончите.</x-ui::dialog-description>
          </x-ui::dialog-header>
          <x-ui::dialog-footer>
            <x-ui::dialog-close>Отмена</x-ui::dialog-close>
            <x-ui::button>Сохранить изменения</x-ui::button>
          </x-ui::dialog-footer>
        </x-ui::dialog-content>
      </x-ui::dialog>
    </div>
    <x-playground.doc-code :title="$codeTitles[\'first-component.6\']" :code="$snippets[\'first-component.6\']" />
    <x-playground.note>
      Dialog Trigger и Dialog Close уже отрисовывают нативную кнопку со стилями триггера. Помещайте текст
      прямо внутрь них. Не вкладывайте другую Button в trigger или close: вложенные кнопки — невалидный HTML,
      и браузер разделяет внешнюю кнопку и её содержимое.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Динамические значения PHP</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Префикс двоеточия у атрибута передаёт PHP-выражение вместо строки. Blade отрисовывает компонент на
      сервере, поэтому значения из контроллера, composer шаблона или блока
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;php</code>
      работают в пропсах и слотах.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'first-component.7\']" :code="$snippets[\'first-component.7\']" />
    <x-playground.note>
      Blade отрисовывается один раз на сервере. PHP-переменная, изменённая позже в том же запросе, не
      обновляет DOM сама по себе. Для клиентского состояния передавайте Alpine-директивы в корневой элемент.
      Компонент отправляет свои атрибуты в корень, поэтому <code>x-data</code>, <code>x-on</code> и
      <code>x-bind</code> работают:
    </x-playground.note>
    <x-playground.doc-code :title="$codeTitles[\'first-component.8\']" :code="$snippets[\'first-component.8\']" />
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Пользовательские CSS-классы</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Передавайте Tailwind-классы в <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">class</code>.
      Сервер объединяет их со значениями по умолчанию компонента с помощью PHP-порта tailwind-merge. Класс
      той же группы, идущий позже, заменяет более ранний. Неклассовые и несвязанные классы Tailwind
      остаются.
    </p>
    <div class="rounded-xl border border-border bg-background p-4">
      <x-ui::button class="w-full bg-blue-600 text-white hover:bg-blue-700 sm:w-auto">
        Пользовательский класс
      </x-ui::button>
    </div>
    <x-playground.doc-code :title="$codeTitles[\'first-component.9\']" :code="$snippets[\'first-component.9\']" />
    <x-playground.note>
      Используйте тот же модификатор при переопределении класса состояния. Например, класс компонента
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">data-[side=right]:right-0</code>
      переопределяется с помощью
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">data-[side=right]:right-4</code>,
      а не обычным <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">right-4</code>.
      Смотрите Styling и Configuration для глобальных вариантов и пользовательских групп классов.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Следующие шаги</h2>
    <div class="grid gap-3 sm:grid-cols-3">
      <a href="{{ \\App\\Support\\PlaygroundUrls::components() }}" class="rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <p class="text-sm font-medium text-foreground">Обзор компонентов</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">Найдите компонент и прочитайте его API Reference.</p>
      </a>
      <a href="{{ \\App\\Support\\PlaygroundUrls::docs(\'styling\') }}" class="rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <p class="text-sm font-medium text-foreground">Стилизация</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">Поймите токены, Tailwind Merge и единицы rem.</p>
      </a>
      <a href="{{ \\App\\Support\\PlaygroundUrls::docs(\'configuration\') }}" class="rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <p class="text-sm font-medium text-foreground">Конфигурация</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">Добавьте варианты и настройте конфигурацию пакета.</p>
      </a>
    </div>
  </section>',
];
