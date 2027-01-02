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
              Blade component library
            </div>
            <h1 class="text-3xl font-semibold tracking-tight text-foreground sm:text-4xl md:text-5xl">Weblegko UI</h1>
            <p class="max-w-xl text-base leading-relaxed text-muted-foreground md:text-lg">
              A standalone Composer package of shadcn/ui-style Blade components for WordPress, Roots Sage 11 and Acorn 6.
              Server-rendered PHP, Alpine.js interaction, Tailwind CSS 4 styling. No React required.
            </p>
            <div class="flex flex-wrap gap-3">
              <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::docs('introduction') }}" size="lg">
                Read the docs
                <x-ui::icon name="arrow-right" data-icon="inline-end" />
              </x-ui::button>
              <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::components() }}" variant="outline" size="lg">
                Browse components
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
            <x-ui::input placeholder="Type something…" />
            <div class="flex flex-wrap gap-2">
              <x-ui::button size="sm">Save</x-ui::button>
              <x-ui::button variant="outline" size="sm">Cancel</x-ui::button>
              <x-ui::button variant="ghost" size="sm">Ghost</x-ui::button>
            </div>
            <x-ui::card>
              <x-ui::card-header>
                <x-ui::card-title>Project</x-ui::card-title>
                <x-ui::card-description>A sample card component.</x-ui::card-description>
              </x-ui::card-header>
              <x-ui::card-content>
                <p class="text-sm text-muted-foreground">Card content goes here.</p>
              </x-ui::card-content>
              <x-ui::card-footer>
                <x-ui::button size="sm">Save</x-ui::button>
              </x-ui::card-footer>
            </x-ui::card>
          </div>
        </div>
      </div>

      <div class="absolute inset-0 transition-opacity duration-700 motion-reduce:transition-none bg-gradient-to-br from-muted/40 via-background to-background opacity-0 z-0 pointer-events-none" :class="{ 'opacity-100 z-10': current === 1, 'opacity-0 z-0 pointer-events-none': current !== 1 }">
        <div class="mx-auto flex h-full max-w-6xl flex-col justify-center gap-6 px-4 md:px-6">
          <div class="space-y-3">
            <h2 class="text-2xl font-semibold tracking-tight text-foreground sm:text-3xl md:text-4xl">Ready-made UI components</h2>
            <p class="max-w-2xl text-base leading-relaxed text-muted-foreground md:text-lg">
              A library of Blade components with variants, sizes and accessible behavior. Drop them into templates and combine them into real interfaces.
            </p>
            <div class="flex flex-wrap gap-3">
              <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::components() }}" size="lg">
                Browse components
                <x-ui::icon name="arrow-right" data-icon="inline-end" />
              </x-ui::button>
              <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::base() . '/docs/' }}" variant="outline" size="lg">
                Read the docs
              </x-ui::button>
            </div>
          </div>
          <div class="hidden grid gap-4 sm:grid-cols-2 md:grid">
            <div class="space-y-3 rounded-xl border border-border bg-muted/30 p-4">
              <p class="text-xs font-medium text-muted-foreground">Buttons</p>
              <div class="flex flex-wrap gap-2">
                <x-ui::button size="sm">Primary</x-ui::button>
                <x-ui::button variant="outline" size="sm">Outline</x-ui::button>
                <x-ui::button variant="secondary" size="sm">Secondary</x-ui::button>
                <x-ui::button variant="ghost" size="sm">Ghost</x-ui::button>
              </div>
            </div>
            <div class="space-y-3 rounded-xl border border-border bg-muted/30 p-4">
              <p class="text-xs font-medium text-muted-foreground">Badges</p>
              <div class="flex flex-wrap gap-2">
                <x-ui::badge>Default</x-ui::badge>
                <x-ui::badge variant="secondary">Secondary</x-ui::badge>
                <x-ui::badge variant="outline">Outline</x-ui::badge>
              </div>
            </div>
            <div class="space-y-3 rounded-xl border border-border bg-muted/30 p-4 sm:col-span-2">
              <p class="text-xs font-medium text-muted-foreground">Card with form</p>
              <x-ui::card>
                <x-ui::card-header>
                  <x-ui::card-title>Project</x-ui::card-title>
                  <x-ui::card-description>A sample card component.</x-ui::card-description>
                </x-ui::card-header>
                <x-ui::card-content class="space-y-3">
                  <x-ui::input placeholder="Project name" />
                  <div class="flex flex-wrap gap-2">
                    <x-ui::button size="sm">Save</x-ui::button>
                    <x-ui::button variant="outline" size="sm">Cancel</x-ui::button>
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
            <h2 class="text-2xl font-semibold tracking-tight text-foreground sm:text-3xl md:text-4xl">Fits your stack</h2>
            <p class="max-w-xl text-base leading-relaxed text-muted-foreground md:text-lg">
              Built for WordPress themes on Roots Sage 11 with Acorn 6. Tailwind CSS 4 for styling, Alpine.js for interaction, Blade for templates.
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
                Installation guide
                <x-ui::icon name="arrow-right" data-icon="inline-end" />
              </x-ui::button>
              <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::docs('setup') }}" variant="outline" size="lg">
                Sage setup
              </x-ui::button>
            </div>
          </div>
          <div class="hidden w-full max-w-sm space-y-3 rounded-xl border border-border bg-muted/30 p-4 md:block">
            <p class="text-xs font-medium text-muted-foreground">Stack</p>
            <ul class="space-y-2 text-sm text-foreground">
              <li class="flex items-center gap-2"><x-ui::icon name="badge-check" class="size-4" /> WordPress projects on Roots Sage 11 with Acorn 6</li>
              <li class="flex items-center gap-2"><x-ui::icon name="badge-check" class="size-4" /> Themes already using Tailwind CSS 4 and Vite</li>
              <li class="flex items-center gap-2"><x-ui::icon name="badge-check" class="size-4" /> shadcn/ui-style components in Blade without React</li>
              <li class="flex items-center gap-2"><x-ui::icon name="badge-check" class="size-4" /> Server-rendered markup with Alpine.js interaction</li>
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
      <h2 class="text-2xl font-semibold tracking-tight text-foreground md:text-3xl">What you get</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground md:text-base">
        Everything you need to build WordPress themes with accessible, consistent UI components, without leaving Blade.
      </p>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <div class="rounded-xl border border-border bg-muted/30 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="component" class="size-4" />
          Server-rendered Blade
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Components render on the server in PHP. Class names merge with tailwind-merge-php before HTML is sent.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="sparkles" class="size-4" />
          shadcn/ui API
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Variants, sizes, data-slot attributes, ARIA roles and keyboard patterns follow the shadcn/ui reference.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="layers" class="size-4" />
          Tailwind Merge
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Pass your own Tailwind classes. Conflicts resolve on the server, so later classes override defaults.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="accessibility" class="size-4" />
          Accessible behavior
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Dialogs, menus, tabs, accordions and popovers include focus handling, Escape to close and keyboard navigation.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="moon" class="size-4" />
          Light and dark tokens
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Design tokens are CSS variables in oklch. The dark class on html switches the palette.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-6">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="shapes" class="size-4" />
          Lucide icons
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">The icon component renders Lucide SVGs on the server through Blade Icons.</p>
      </div>
    </div>
  </section>

  <section class="space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div class="space-y-2">
        <h2 class="text-2xl font-semibold tracking-tight text-foreground md:text-3xl">Components in action</h2>
        <p class="max-w-2xl text-sm leading-relaxed text-muted-foreground md:text-base">
          A small sample of real components from the library. Every one is a Blade component you can drop into a template.
        </p>
      </div>
      <a href="{{ \App\Support\PlaygroundUrls::components() }}" class="text-sm font-medium text-foreground underline underline-offset-4">View all components</a>
    </div>
    <div class="rounded-2xl border border-border bg-card p-6 md:p-8">
      <div class="grid gap-6 md:grid-cols-2">
        <div class="space-y-4">
          <div class="flex flex-wrap gap-2">
            <x-ui::button>Primary</x-ui::button>
            <x-ui::button variant="outline">Outline</x-ui::button>
            <x-ui::button variant="secondary">Secondary</x-ui::button>
            <x-ui::button variant="ghost">Ghost</x-ui::button>
          </div>
          <div class="flex flex-wrap gap-2">
            <x-ui::badge>Default</x-ui::badge>
            <x-ui::badge variant="secondary">Secondary</x-ui::badge>
            <x-ui::badge variant="outline">Outline</x-ui::badge>
            <x-ui::badge variant="destructive">Destructive</x-ui::badge>
          </div>
          <x-ui::input placeholder="Type something…" />
        </div>
        <x-ui::card>
          <x-ui::card-header>
            <x-ui::card-title>Project</x-ui::card-title>
            <x-ui::card-description>A sample card component.</x-ui::card-description>
          </x-ui::card-header>
          <x-ui::card-content>
            <p class="text-sm text-muted-foreground">Card content goes here.</p>
          </x-ui::card-content>
          <x-ui::card-footer>
            <x-ui::button size="sm">Save</x-ui::button>
          </x-ui::card-footer>
        </x-ui::card>
      </div>
    </div>
  </section>

  <section class="grid gap-8 lg:grid-cols-2">
    <div class="space-y-4">
      <h2 class="text-2xl font-semibold tracking-tight text-foreground">Good fit</h2>
      <ul class="space-y-2 text-sm leading-relaxed text-muted-foreground">
        <li class="flex items-start gap-2"><x-ui::icon name="badge-check" class="mt-0.5 size-4 text-foreground" /> WordPress projects built on Roots Sage 11 with Acorn 6.</li>
        <li class="flex items-start gap-2"><x-ui::icon name="badge-check" class="mt-0.5 size-4 text-foreground" /> Themes that already use Tailwind CSS 4 and Vite.</li>
        <li class="flex items-start gap-2"><x-ui::icon name="badge-check" class="mt-0.5 size-4 text-foreground" /> Teams that want shadcn/ui-style components in Blade without React.</li>
        <li class="flex items-start gap-2"><x-ui::icon name="badge-check" class="mt-0.5 size-4 text-foreground" /> Projects that need server-rendered markup and Alpine.js interaction.</li>
      </ul>
    </div>
    <div class="space-y-4">
      <h2 class="text-2xl font-semibold tracking-tight text-foreground">Not supported yet</h2>
      <ul class="space-y-2 text-sm leading-relaxed text-muted-foreground">
        <li class="flex items-start gap-2"><x-ui::icon name="circle-alert" class="mt-0.5 size-4 text-foreground" /> Laravel. A Laravel adapter is planned as a separate stage.</li>
        <li class="flex items-start gap-2"><x-ui::icon name="circle-alert" class="mt-0.5 size-4 text-foreground" /> Classic WordPress themes without Sage and Acorn.</li>
        <li class="flex items-start gap-2"><x-ui::icon name="circle-alert" class="mt-0.5 size-4 text-foreground" /> Projects that do not use Tailwind CSS 4.</li>
        <li class="flex items-start gap-2"><x-ui::icon name="circle-alert" class="mt-0.5 size-4 text-foreground" /> React applications. React is used only in reference-shadcn for comparison.</li>
      </ul>
    </div>
  </section>

  <section class="space-y-8">
    <div class="space-y-2">
      <h2 class="text-2xl font-semibold tracking-tight text-foreground md:text-3xl">Quick start</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground md:text-base">
        Use components in a Sage 11 theme in three steps. The Installation and Setup pages explain each step in detail.
      </p>
    </div>
    <x-playground.doc-code :title="$codeTitles['home.6']" :code="$snippets['home.6']" />
    <div class="flex flex-wrap gap-3">
      <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::docs('installation') }}">Installation guide</x-ui::button>
      <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::docs('setup') }}" variant="outline">Sage setup</x-ui::button>
    </div>
  </section>

  <section class="rounded-2xl border border-border bg-muted/30 p-8 text-center space-y-4 md:p-12">
    <h2 class="text-2xl font-semibold tracking-tight text-foreground md:text-3xl">Ready to build?</h2>
    <p class="mx-auto max-w-xl text-sm leading-relaxed text-muted-foreground md:text-base">
      Install the package, import the CSS and JavaScript, and start using components in your Blade templates.
    </p>
    <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::docs('installation') }}" size="lg">
      Get started
      <x-ui::icon name="arrow-right" data-icon="inline-end" />
    </x-ui::button>
  </section>
</div>
LANDING,
];
