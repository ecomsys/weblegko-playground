<?php

return [
    'codeTitles' => [
        'home.6' => 'Blade',
    ],
    'body' => <<<'LANDING'
<div class="space-y-20 md:space-y-28">
  <section
    class="relative left-1/2 w-screen -translate-x-1/2 overflow-hidden h-[34rem] sm:h-[36rem] md:h-[40rem]"
    x-data="{ current: 0, count: 3, timer: null, reduced: window.matchMedia('(prefers-reduced-motion: reduce)').matches, startX: 0, readyAt: 0,
      init() { this.readyAt = Date.now(); this.current = 0; if (!this.reduced) this.start(); },
      start() { this.stop(); this.timer = setInterval(() => { this.current = (this.current + 1) % this.count; }, 10000); },
      stop() { if (this.timer) { clearInterval(this.timer); this.timer = null; } },
      pause() { if (Date.now() - this.readyAt < 1500) return; this.stop(); },
      resume() { if (!this.reduced) this.start(); },
      go(i) { this.current = i; this.start(); },
      next() { this.current = (this.current + 1) % this.count; this.start(); },
      prev() { this.current = (this.current - 1 + this.count) % this.count; this.start(); },
      touchStart(e) { this.startX = e.changedTouches[0].clientX; },
      touchEnd(e) { const dx = e.changedTouches[0].clientX - this.startX; if (Math.abs(dx) > 50) { dx < 0 ? this.next() : this.prev(); } },
      destroy() { this.stop(); }
    }"
    @mouseenter="pause()"
    @mouseleave="resume()"
    @touchstart.passive="touchStart($event)"
    @touchend.passive="touchEnd($event)"
    @keydown.arrow-right.prevent="next()"
    @keydown.arrow-left.prevent="prev()"
    tabindex="0"
    aria-roledescription="carousel"
    aria-label="Hero"
  >
    <div class="absolute inset-0 bg-gradient-to-br from-primary/10 via-background to-background"></div>

    <div class="relative h-full">
      <div class="absolute inset-0 transition-opacity duration-700 motion-reduce:transition-none opacity-100 z-10" :class="{ 'opacity-100 z-10': current === 0, 'opacity-0 z-0 pointer-events-none': current !== 0 }">
        <div class="mx-auto flex h-full max-w-6xl items-center gap-8 px-4 md:px-6 md:gap-12">
          <div class="flex-1 space-y-5">
            <div class="inline-flex items-center gap-2 rounded-full border border-border bg-muted/50 px-3 py-1 text-xs font-medium text-muted-foreground">
              <x-ui::icon name="sparkles" class="size-3.5" />
              Библиотека Blade-компонентов
            </div>
            <h1 class="text-3xl font-semibold tracking-tight text-foreground sm:text-4xl md:text-5xl">Weblegko UI</h1>
            <p class="max-w-xl text-base leading-relaxed text-muted-foreground md:text-lg">
              Отдельный Composer-пакет компонентов в стиле shadcn/ui для WordPress, Roots Sage 11 и Acorn 6.
              Серверный рендеринг PHP, взаимодействие через Alpine.js, стилизация Tailwind CSS 4. React не требуется.
            </p>
            <div class="flex flex-wrap gap-3">
              <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::docs('introduction') }}" size="lg">
                Читать документацию
                <x-ui::icon name="arrow-right" data-icon="inline-end" />
              </x-ui::button>
              <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::components() }}" variant="outline" size="lg">
                Обзор компонентов
              </x-ui::button>
            </div>
            <div class="hidden flex-wrap gap-2 text-xs text-muted-foreground md:flex">
              <span class="rounded-full border border-border bg-background px-2.5 py-1">PHP 8.4+</span>
              <span class="rounded-full border border-border bg-background px-2.5 py-1">Sage 11</span>
              <span class="rounded-full border border-border bg-background px-2.5 py-1">Acorn 6</span>
              <span class="rounded-full border border-border bg-background px-2.5 py-1">Tailwind CSS 4</span>
              <span class="rounded-full border border-border bg-background px-2.5 py-1">Alpine.js</span>
              <span class="rounded-full border border-border bg-background px-2.5 py-1">Composer</span>
            </div>
          </div>
          <div class="hidden w-full max-w-sm space-y-3 rounded-xl border border-border bg-muted/30 p-4 md:block">
            <div class="flex flex-wrap gap-2">
              <x-ui::badge>Default</x-ui::badge>
              <x-ui::badge variant="secondary">Secondary</x-ui::badge>
              <x-ui::badge variant="outline">Outline</x-ui::badge>
              <x-ui::badge variant="destructive">Destructive</x-ui::badge>
            </div>
            <x-ui::input placeholder="Введите текст…" />
            <div class="flex flex-wrap gap-2">
              <x-ui::button size="sm">Сохранить</x-ui::button>
              <x-ui::button variant="outline" size="sm">Отмена</x-ui::button>
              <x-ui::button variant="ghost" size="sm">Ghost</x-ui::button>
            </div>
            <x-ui::card>
              <x-ui::card-header>
                <x-ui::card-title>Проект</x-ui::card-title>
                <x-ui::card-description>Пример компонента карточки.</x-ui::card-description>
              </x-ui::card-header>
              <x-ui::card-content>
                <p class="text-sm text-muted-foreground">Содержимое карточки.</p>
              </x-ui::card-content>
              <x-ui::card-footer>
                <x-ui::button size="sm">Сохранить</x-ui::button>
              </x-ui::card-footer>
            </x-ui::card>
          </div>
        </div>
      </div>

      <div class="absolute inset-0 transition-opacity duration-700 motion-reduce:transition-none bg-gradient-to-br from-muted/40 via-background to-background opacity-0 z-0 pointer-events-none" :class="{ 'opacity-100 z-10': current === 1, 'opacity-0 z-0 pointer-events-none': current !== 1 }">
        <div class="mx-auto flex h-full max-w-6xl flex-col justify-center gap-6 px-4 md:px-6">
          <div class="space-y-3">
            <h2 class="text-2xl font-semibold tracking-tight text-foreground sm:text-3xl md:text-4xl">Готовые UI-компоненты</h2>
            <p class="max-w-2xl text-base leading-relaxed text-muted-foreground md:text-lg">
              Библиотека Blade-компонентов с вариантами, размерами и доступным поведением. Вставляйте их в шаблоны и комбинируйте в реальные интерфейсы.
            </p>
            <div class="flex flex-wrap gap-3">
              <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::components() }}" size="lg">
                Обзор компонентов
                <x-ui::icon name="arrow-right" data-icon="inline-end" />
              </x-ui::button>
              <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::base() . '/docs/' }}" variant="outline" size="lg">
                Читать документацию
              </x-ui::button>
            </div>
          </div>
          <div class="hidden grid gap-4 sm:grid-cols-2 md:grid">
            <div class="space-y-3 rounded-xl border border-border bg-muted/30 p-4">
              <p class="text-xs font-medium text-muted-foreground">Кнопки</p>
              <div class="flex flex-wrap gap-2">
                <x-ui::button size="sm">Primary</x-ui::button>
                <x-ui::button variant="outline" size="sm">Outline</x-ui::button>
                <x-ui::button variant="secondary" size="sm">Secondary</x-ui::button>
                <x-ui::button variant="ghost" size="sm">Ghost</x-ui::button>
              </div>
            </div>
            <div class="space-y-3 rounded-xl border border-border bg-muted/30 p-4">
              <p class="text-xs font-medium text-muted-foreground">Бейджи</p>
              <div class="flex flex-wrap gap-2">
                <x-ui::badge>Default</x-ui::badge>
                <x-ui::badge variant="secondary">Secondary</x-ui::badge>
                <x-ui::badge variant="outline">Outline</x-ui::badge>
              </div>
            </div>
            <div class="space-y-3 rounded-xl border border-border bg-muted/30 p-4 sm:col-span-2">
              <p class="text-xs font-medium text-muted-foreground">Карточка с формой</p>
              <x-ui::card>
                <x-ui::card-header>
                  <x-ui::card-title>Проект</x-ui::card-title>
                  <x-ui::card-description>Пример компонента карточки.</x-ui::card-description>
                </x-ui::card-header>
                <x-ui::card-content class="space-y-3">
                  <x-ui::input placeholder="Название проекта" />
                  <div class="flex flex-wrap gap-2">
                    <x-ui::button size="sm">Сохранить</x-ui::button>
                    <x-ui::button variant="outline" size="sm">Отмена</x-ui::button>
                  </div>
                </x-ui::card-content>
              </x-ui::card>
            </div>
          </div>
        </div>
      </div>

      <div class="absolute inset-0 transition-opacity duration-700 motion-reduce:transition-none bg-gradient-to-br from-accent/20 via-background to-background opacity-0 z-0 pointer-events-none" :class="{ 'opacity-100 z-10': current === 2, 'opacity-0 z-0 pointer-events-none': current !== 2 }">
        <div class="mx-auto flex h-full max-w-6xl items-center gap-8 px-4 md:px-6 md:gap-12">
          <div class="flex-1 space-y-5">
            <h2 class="text-2xl font-semibold tracking-tight text-foreground sm:text-3xl md:text-4xl">Вписывается в ваш стек</h2>
            <p class="max-w-xl text-base leading-relaxed text-muted-foreground md:text-lg">
              Создано для тем WordPress на Roots Sage 11 с Acorn 6. Tailwind CSS 4 для стилей, Alpine.js для взаимодействия, Blade для шаблонов.
            </p>
            <div class="flex flex-wrap gap-2 text-xs text-muted-foreground">
              <span class="rounded-full border border-border bg-background px-2.5 py-1">WordPress</span>
              <span class="rounded-full border border-border bg-background px-2.5 py-1">Sage 11</span>
              <span class="rounded-full border border-border bg-background px-2.5 py-1">Acorn 6</span>
              <span class="rounded-full border border-border bg-background px-2.5 py-1">Tailwind CSS 4</span>
              <span class="rounded-full border border-border bg-background px-2.5 py-1">Alpine.js</span>
              <span class="rounded-full border border-border bg-background px-2.5 py-1">Composer</span>
            </div>
            <div class="flex flex-wrap gap-3">
              <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::docs('installation') }}" size="lg">
                Руководство по установке
                <x-ui::icon name="arrow-right" data-icon="inline-end" />
              </x-ui::button>
              <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::docs('setup') }}" variant="outline" size="lg">
                Настройка Sage
              </x-ui::button>
            </div>
          </div>
          <div class="hidden w-full max-w-sm space-y-3 rounded-xl border border-border bg-muted/30 p-4 md:block">
            <p class="text-xs font-medium text-muted-foreground">Стек</p>
            <ul class="space-y-2 text-sm text-foreground">
              <li class="flex items-center gap-2"><x-ui::icon name="badge-check" class="size-4" /> Проекты WordPress на Roots Sage 11 с Acorn 6</li>
              <li class="flex items-center gap-2"><x-ui::icon name="badge-check" class="size-4" /> Темы, уже использующие Tailwind CSS 4 и Vite</li>
              <li class="flex items-center gap-2"><x-ui::icon name="badge-check" class="size-4" /> Компоненты в стиле shadcn/ui в Blade без React</li>
              <li class="flex items-center gap-2"><x-ui::icon name="badge-check" class="size-4" /> Серверная разметка с взаимодействием через Alpine.js</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="absolute bottom-4 left-0 right-0 z-20 flex items-center justify-center gap-2">
      <template x-for="(s, i) in count" :key="i">
        <button
          type="button"
          class="h-2 rounded-full transition-all motion-reduce:transition-none"
          :class="current === i ? 'w-6 bg-foreground' : 'w-2 bg-foreground/40 hover:bg-foreground/60'"
          @click="go(i)"
          :aria-label="'Slide ' + (i + 1)"
          :aria-current="current === i ? 'true' : 'false'"
        ></button>
      </template>
    </div>
  </section>


  <section class="space-y-8">
    <div class="space-y-2">
      <h2 class="text-2xl font-semibold tracking-tight text-foreground md:text-3xl">Что вы получаете</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground md:text-base">
        Всё необходимое для создания тем WordPress с доступными и единообразными UI-компонентами, не выходя за пределы Blade.
      </p>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <div class="rounded-xl border border-border bg-muted/30 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="component" class="size-4" />
          Серверный рендеринг Blade
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Компоненты отрисовываются на сервере в PHP. Имена классов объединяются с tailwind-merge-php до отправки HTML.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="sparkles" class="size-4" />
          API shadcn/ui
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Варианты, размеры, data-slot атрибуты, ARIA-роли и клавиатурные паттерны следуют reference-приложению shadcn/ui.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="layers" class="size-4" />
          Tailwind Merge
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Передавайте собственные Tailwind-классы. Конфликты разрешаются на сервере, поэтому более поздние классы переопределяют значения по умолчанию.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="accessibility" class="size-4" />
          Доступное поведение
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Диалоги, меню, вкладки, аккордеоны и popover включают обработку фокуса, закрытие по Escape и клавиатурную навигацию.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="moon" class="size-4" />
          Светлые и тёмные токены
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Дизайн-токены — CSS-переменные в oklch. Класс dark на элементе html переключает палитру.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="shapes" class="size-4" />
          Иконки Lucide
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Компонент иконок отрисовывает Lucide SVG на сервере через Blade Icons.</p>
      </div>
    </div>
  </section>

  <section class="space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div class="space-y-2">
        <h2 class="text-2xl font-semibold tracking-tight text-foreground md:text-3xl">Компоненты в действии</h2>
        <p class="max-w-2xl text-sm leading-relaxed text-muted-foreground md:text-base">
          Небольшая выборка реальных компонентов из библиотеки. Каждый из них — Blade-компонент, который можно вставить в шаблон.
        </p>
      </div>
      <a href="{{ \App\Support\PlaygroundUrls::components() }}" class="text-sm font-medium text-foreground underline underline-offset-4">Все компоненты</a>
    </div>
    <div class="rounded-2xl border border-border bg-card p-6 md:p-8">
      <div class="grid gap-6 md:grid-cols-2">
        <div class="space-y-4">
          <div class="flex flex-wrap gap-2">
            <x-ui::button>Основная</x-ui::button>
            <x-ui::button variant="outline">Контурная</x-ui::button>
            <x-ui::button variant="secondary">Вторичная</x-ui::button>
            <x-ui::button variant="ghost">Прозрачная</x-ui::button>
          </div>
          <div class="flex flex-wrap gap-2">
            <x-ui::badge>По умолчанию</x-ui::badge>
            <x-ui::badge variant="secondary">Вторичная</x-ui::badge>
            <x-ui::badge variant="outline">Контурная</x-ui::badge>
            <x-ui::badge variant="destructive">Опасная</x-ui::badge>
          </div>
          <x-ui::input placeholder="Введите текст…" />
        </div>
        <x-ui::card>
          <x-ui::card-header>
            <x-ui::card-title>Проект</x-ui::card-title>
            <x-ui::card-description>Пример компонента карточки.</x-ui::card-description>
          </x-ui::card-header>
          <x-ui::card-content>
            <p class="text-sm text-muted-foreground">Содержимое карточки.</p>
          </x-ui::card-content>
          <x-ui::card-footer>
            <x-ui::button size="sm">Сохранить</x-ui::button>
          </x-ui::card-footer>
        </x-ui::card>
      </div>
    </div>
  </section>

  <section class="grid gap-8 lg:grid-cols-2">
    <div class="space-y-4">
      <h2 class="text-2xl font-semibold tracking-tight text-foreground">Подходит</h2>
      <ul class="space-y-2 text-sm leading-relaxed text-muted-foreground">
        <li class="flex items-start gap-2"><x-ui::icon name="badge-check" class="mt-0.5 size-4 text-foreground" /> Проекты WordPress, построенные на Roots Sage 11 с Acorn 6.</li>
        <li class="flex items-start gap-2"><x-ui::icon name="badge-check" class="mt-0.5 size-4 text-foreground" /> Темы, которые уже используют Tailwind CSS 4 и Vite.</li>
        <li class="flex items-start gap-2"><x-ui::icon name="badge-check" class="mt-0.5 size-4 text-foreground" /> Команды, которым нужны компоненты в стиле shadcn/ui в Blade без React.</li>
        <li class="flex items-start gap-2"><x-ui::icon name="badge-check" class="mt-0.5 size-4 text-foreground" /> Проекты, которым нужна серверная разметка и взаимодействие через Alpine.js.</li>
      </ul>
    </div>
    <div class="space-y-4">
      <h2 class="text-2xl font-semibold tracking-tight text-foreground">Пока не поддерживается</h2>
      <ul class="space-y-2 text-sm leading-relaxed text-muted-foreground">
        <li class="flex items-start gap-2"><x-ui::icon name="circle-alert" class="mt-0.5 size-4 text-foreground" /> Laravel. Адаптер для Laravel запланирован как отдельный этап.</li>
        <li class="flex items-start gap-2"><x-ui::icon name="circle-alert" class="mt-0.5 size-4 text-foreground" /> Классические темы WordPress без Sage и Acorn.</li>
        <li class="flex items-start gap-2"><x-ui::icon name="circle-alert" class="mt-0.5 size-4 text-foreground" /> Проекты, не использующие Tailwind CSS 4.</li>
        <li class="flex items-start gap-2"><x-ui::icon name="circle-alert" class="mt-0.5 size-4 text-foreground" /> React-приложения. React используется только в reference-shadcn для сравнения.</li>
      </ul>
    </div>
  </section>

  <section class="space-y-8">
    <div class="space-y-2">
      <h2 class="text-2xl font-semibold tracking-tight text-foreground md:text-3xl">Быстрый старт</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground md:text-base">
        Используйте компоненты в теме Sage 11 за три шага. Страницы Installation и Setup подробно объясняют каждый шаг.
      </p>
    </div>
    <x-playground.doc-code :title="$codeTitles['home.6']" :code="$snippets['home.6']" />
    <div class="flex flex-wrap gap-3">
      <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::docs('installation') }}">Руководство по установке</x-ui::button>
      <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::docs('setup') }}" variant="outline">Настройка Sage</x-ui::button>
    </div>
  </section>

  <section class="rounded-2xl border border-border bg-muted/30 p-8 text-center space-y-4 md:p-12">
    <h2 class="text-2xl font-semibold tracking-tight text-foreground md:text-3xl">Готовы начать?</h2>
    <p class="mx-auto max-w-xl text-sm leading-relaxed text-muted-foreground md:text-base">
      Установите пакет, импортируйте CSS и JavaScript, и начните использовать компоненты в Blade-шаблонах.
    </p>
    <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::docs('installation') }}" size="lg">
      Начать
      <x-ui::icon name="arrow-right" data-icon="inline-end" />
    </x-ui::button>
  </section>
</div>
LANDING,
];
