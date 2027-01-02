<div class="space-y-10">
  <header class="space-y-4 border-b border-border pb-8">
    <div class="inline-flex items-center gap-2 rounded-full border border-border bg-muted/50 px-3 py-1 text-xs font-medium text-muted-foreground">
      <x-ui::icon name="book-open" class="size-3.5" />
      Documentation
    </div>
    <div class="space-y-2">
      <h1 class="text-3xl font-semibold tracking-tight text-foreground sm:text-4xl">Weblegko UI</h1>
      <p class="max-w-3xl text-base leading-relaxed text-muted-foreground">
        A standalone Composer package with Blade UI components for WordPress, Roots Sage 11 and Acorn 6.
        The components follow the design, variants and behavior of shadcn/ui, with PHP on the server,
        Alpine.js for interaction and Tailwind CSS 4 for styling. React is not required.
      </p>
    </div>
    <div class="flex flex-wrap gap-2">
      <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::docs('installation') }}">
        Install the package
        <x-ui::icon name="arrow-right" data-icon="inline-end" />
      </x-ui::button>
      <x-ui::button as="a" href="{{ \App\Support\PlaygroundUrls::components() }}" variant="outline">
        Browse components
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
      <h2 class="text-base font-semibold tracking-tight text-foreground">What is Weblegko UI?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Weblegko UI is a Blade component library with the Composer package name
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko/ui</code>
        and the namespace
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Weblegko\UI\</code>.
        Use components in Blade templates with the
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::</code> prefix, for example
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::button&gt;</code>.
        The package provides PHP component classes, Blade templates, CSS design tokens and Alpine.js modules.
        The service provider registers the view namespace
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui</code>,
        the Blade component namespace and the Tailwind Merge helper.
      </p>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        The library is designed for a Roots Sage 11 theme on WordPress with Acorn 6. It does not bundle
        Alpine.js, Tailwind CSS or Vite. Your theme provides them, and the documentation shows the
        required setup.
      </p>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="component" class="size-4" />
          Server-rendered Blade
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Components render on the server in PHP. Class names are merged with tailwind-merge-php before the HTML is sent to the browser.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="sparkles" class="size-4" />
          shadcn/ui API
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Variants, sizes, data-slot attributes, ARIA roles and keyboard patterns follow the shadcn/ui components in the reference app.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="layers" class="size-4" />
          Tailwind Merge
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Pass your own Tailwind classes with class=. Conflicts are resolved on the server, so later classes override the defaults.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="accessibility" class="size-4" />
          Accessible behavior
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Dialogs, menus, tabs, accordions and popovers include focus handling, Escape to close and keyboard navigation.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="moon" class="size-4" />
          Light and dark tokens
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Design tokens are CSS variables in oklch. The dark class on the html element switches the palette.</p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="shapes" class="size-4" />
          Lucide icons
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">The icon component renders Lucide SVG icons on the server through Blade Icons and mallardduck/blade-lucide-icons.</p>
      </div>
    </div>
  </section>

  <section class="space-y-4">
    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Architecture</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        The package contains all library code. This Playground is a separate WordPress application that
        installs the package through Composer and shows the documentation and component demos.
      </p>
    </div>
    <x-playground.doc-code title="Package structure">
@verbatim
weblegko-ui/
├── composer.json            # package weblegko/ui, PSR-4, Acorn discovery
├── config/weblegko-ui.php   # variants, icon prefix, tailwind-merge class groups
├── src/
│   ├── WeblegkoServiceProvider.php
│   ├── Components/          # PHP component classes
│   └── Support/ClassNames.php
└── resources/
    ├── views/components/    # Blade templates (namespace ui)
    ├── css/weblegko-ui.css  # tokens, variants and base styles
    └── js/                  # Alpine modules, ui.js and floating.js
@endverbatim
    </x-playground.doc-code>
    <x-playground.note>
      The service provider is discovered by Acorn through
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">extra.acorn.providers</code>
      in the package composer.json. It merges the configuration, registers the
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui</code>
      view namespace and Blade components, and exposes the
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">twMerge</code>
      attribute macro. CSS and JavaScript are imported from the package path through your theme Vite build.
    </x-playground.note>
  </section>

  <section class="space-y-4">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Who is it for?</h2>
    <div class="grid gap-3 sm:grid-cols-2">
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="badge-check" class="size-4" />
          Good fit
        </div>
        <ul class="mt-2 space-y-1.5 text-sm leading-relaxed text-muted-foreground">
          <li>WordPress projects built on Roots Sage 11 with Acorn 6.</li>
          <li>Themes that already use Tailwind CSS 4 and Vite.</li>
          <li>Teams that want shadcn/ui-style components in Blade without React.</li>
          <li>Projects that need server-rendered markup and Alpine.js interaction.</li>
        </ul>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="circle-alert" class="size-4" />
          Not supported yet
        </div>
        <ul class="mt-2 space-y-1.5 text-sm leading-relaxed text-muted-foreground">
          <li>Laravel. A Laravel adapter is planned as a separate stage.</li>
          <li>Classic WordPress themes without Sage and Acorn. The provider, Blade namespace and Vite setup above are required.</li>
          <li>Projects that do not use Tailwind CSS 4. The library CSS is processed by Tailwind and is not shipped as a standalone bundle.</li>
          <li>React applications. React is used only in the reference-shadcn folder for comparison.</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="space-y-4">
    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Quick start</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Follow these steps in a Sage 11 theme. The Installation and Setup pages explain each step in detail.
      </p>
    </div>

    <div class="space-y-3">
      <h3 class="text-sm font-medium text-foreground">1. Add the package to your theme</h3>
      <p class="text-sm leading-relaxed text-muted-foreground">
        The package is not published on Packagist yet. Add the Weblegko UI repository as a Composer VCS repository
        in your theme composer.json and require the dev version. Component sources are installed separately from
        the published Registry into app/UI/Components/.
      </p>
      <x-playground.doc-code title="composer.json (theme)">
@verbatim
"repositories": [
  {
    "type": "vcs",
    "url": "https://github.com/ecomsys/weblegko-ui"
  }
],
"minimum-stability": "dev",
"prefer-stable": true,
"require": {
  "weblegko/ui": "@dev"
}
@endverbatim
      </x-playground.doc-code>
      <x-playground.doc-code title="Terminal">
@verbatim
composer update weblegko/ui
wp acorn weblegko:add button
@endverbatim
      </x-playground.doc-code>
    </div>

    <div class="space-y-3">
      <h3 class="text-sm font-medium text-foreground">2. Import CSS and JavaScript in Vite</h3>
      <x-playground.doc-code title="resources/css/app.css">
@verbatim
@import "tailwindcss/theme.css" layer(theme) theme(static);
@import "tailwindcss/preflight.css" layer(base);
@import "tailwindcss/utilities.css";
@import "../../vendor/weblegko/ui/resources/css/weblegko-ui.css";
@import "./weblegko-ui.generated.css";

@source "../../app/UI/Components/**/*.blade.php";
@source "../../app/UI/Components/**/*.php";
@source "../../app/UI/Components/**/*.js";
@endverbatim
      </x-playground.doc-code>
      <x-playground.doc-code title="resources/js/app.js">
@verbatim
import Alpine from 'alpinejs';
import { install } from './weblegko-ui.generated.js';

window.Alpine = Alpine;
install(Alpine);
Alpine.start();
@endverbatim
      </x-playground.doc-code>
    </div>

    <div class="space-y-3">
      <h3 class="text-sm font-medium text-foreground">3. Use a component</h3>
      <x-playground.doc-code title="Blade">
@verbatim
<x-ui::button>Save changes</x-ui::button>
<x-ui::button variant="outline" size="sm">Cancel</x-ui::button>
@endverbatim
      </x-playground.doc-code>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Documentation</h2>
    <div class="grid gap-3 sm:grid-cols-3">
      <a href="{{ \App\Support\PlaygroundUrls::docs('introduction') }}" class="group rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="book-open" class="size-4" />
          Getting Started
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Introduction, installation, Sage setup and your first component.</p>
        <div class="mt-3 flex flex-wrap gap-x-3 gap-y-1 text-xs text-muted-foreground">
          <span class="group-hover:text-foreground">Introduction</span>
          <span class="group-hover:text-foreground">Installation</span>
          <span class="group-hover:text-foreground">Setup</span>
          <span class="group-hover:text-foreground">First Component</span>
        </div>
      </a>
      <a href="{{ \App\Support\PlaygroundUrls::docs('styling') }}" class="group rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="palette" class="size-4" />
          Guides
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">Styling, theming, icons, configuration, accessibility and production.</p>
        <div class="mt-3 flex flex-wrap gap-x-3 gap-y-1 text-xs text-muted-foreground">
          <span class="group-hover:text-foreground">Styling</span>
          <span class="group-hover:text-foreground">Theming</span>
          <span class="group-hover:text-foreground">Icons</span>
          <span class="group-hover:text-foreground">Configuration</span>
          <span class="group-hover:text-foreground">Accessibility</span>
          <span class="group-hover:text-foreground">Production</span>
          <span class="group-hover:text-foreground">Troubleshooting</span>
          <span class="group-hover:text-foreground">FAQ</span>
        </div>
      </a>
      <a href="{{ \App\Support\PlaygroundUrls::components() }}" class="group rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <div class="flex items-center gap-2 text-sm font-medium text-foreground">
          <x-ui::icon name="component" class="size-4" />
          Components
        </div>
        <p class="mt-2 text-sm leading-relaxed text-muted-foreground">The catalog of all components. Every component page includes examples and an API Reference.</p>
        <div class="mt-3 text-xs text-muted-foreground group-hover:text-foreground">Open the catalog</div>
      </a>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Project status</h2>
    <x-playground.note title="Active development">
      Weblegko UI is in active development. The package is not published on Packagist yet, so installation
      currently uses a local Composer path repository. The Playground contains 68 component pages with demos
      and API Reference sections. Laravel support is not available. The viewport scaling script and the theme
      toggle in this Playground are Playground-only examples; they are not part of the package.
    </x-playground.note>
  </section>
</div>
