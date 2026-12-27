<x-playground.docs-page
  title="Setup and Assets"
  description="Service provider discovery, CSS and JavaScript imports, Vite and Alpine setup in a Sage 11 theme."
>
  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Service provider and Acorn discovery</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      You do not register the provider manually. The package composer.json declares it in
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">extra.acorn.providers</code>,
      and Acorn discovers it during package discovery:
    </p>
    <x-playground.doc-code title="weblegko-ui/composer.json">
@verbatim
"extra": {
  "acorn": {
    "providers": [
      "Weblegko\\UI\\WeblegkoServiceProvider"
    ]
  }
}
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      In its boot method, <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Weblegko\UI\WeblegkoServiceProvider</code>
      merges the package config, loads Blade views from the package under the
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui</code> namespace,
      registers the Blade component namespace, adds the aliases
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::switch</code> and
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::empty</code>,
      and registers the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">twMerge</code>
      attribute macro.
    </p>
    <x-playground.doc-code title="Terminal">
@verbatim
wp acorn package:discover
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Run this command when the package is added to an existing project or when Acorn reports that the
      provider is missing. It regenerates the cached package manifest.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Connect CSS</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The package ships raw CSS, not compiled assets. Import
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.css</code>
      in the theme Tailwind entry and add Tailwind source paths for the package Blade, PHP and JavaScript files.
      The following example assumes the package is installed in the theme
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">vendor/</code> directory.
      Adjust the relative paths if your Composer vendor directory is in another location.
    </p>
    <x-playground.doc-code title="resources/css/app.css">
@verbatim
@import "tailwindcss/theme.css" layer(theme) theme(static);
@import "tailwindcss/preflight.css" layer(base);
@import "tailwindcss/utilities.css";
@import "../../vendor/weblegko/ui/resources/css/weblegko-ui.css";

@source "../../app/**/*.php";
@source "../**/*.blade.php";
@source "../**/*.js";
@source "../../vendor/weblegko/ui/resources/views/**/*.blade.php";
@source "../../vendor/weblegko/ui/src/**/*.php";
@source "../../vendor/weblegko/ui/resources/js/**/*.js";
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.css</code>
      imports <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">tw-animate.css</code>,
      defines the design tokens and custom variants, and contains base styles for tooltips, scroll areas,
      sliders and rem-based border widths. It relies on Tailwind CSS 4 processing; it is not self-contained CSS.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Connect JavaScript and Alpine.js</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The theme provides Alpine.js. The package does not import or bundle Alpine; it registers its Alpine data
      modules with the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">install()</code>
      function from <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui.js</code>.
    </p>
    <x-playground.doc-code title="resources/js/app.js">
@verbatim
import Alpine from 'alpinejs';
import { install } from '../../vendor/weblegko/ui/resources/js/ui.js';

window.Alpine = Alpine;
install(Alpine);
Alpine.start();
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Install Alpine in the theme if it is missing:
    </p>
    <x-playground.doc-code title="Terminal">
@verbatim
npm install alpinejs
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">install()</code>
      is idempotent: it remembers the Alpine instance and registers each module once. If the theme starts
      Alpine elsewhere, call <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">install(Alpine)</code>
      before <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Alpine.start()</code>.
      Do not load a second copy of Alpine on the same page. Static components such as Button, Badge, Card or
      Table do not need JavaScript.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Vite in the theme</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI has no Vite plugin. Your theme Vite build processes the imports above. Use the standard
      Sage 11 setup with <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;tailwindcss/vite</code>
      and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">laravel-vite-plugin</code>,
      and load the entries in your Blade layout:
    </p>
    <x-playground.doc-code title="layouts/app.blade.php">
@verbatim
@vite(['resources/css/app.css', 'resources/js/app.js'])
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Run the theme scripts from the theme directory. The Playground uses Vite with
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">base: '/app/themes/sage/public/build/'</code>
      and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;roots/vite-plugin</code>
      for the WordPress editor and theme.json entries. Copy those entries only if your theme uses them.
    </p>
    <x-playground.doc-code title="Terminal">
@verbatim
npm install
npm run dev
npm run build
@endverbatim
    </x-playground.doc-code>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">What is automatic and what is manual</h2>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Task</th>
            <th class="px-3 py-2 font-medium">Mode</th>
            <th class="px-3 py-2 font-medium">Notes</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Service provider</td>
            <td class="px-3 py-2 text-muted-foreground">Automatic</td>
            <td class="px-3 py-2 text-muted-foreground">Acorn discovery from package composer.json; run package:discover if cached.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Blade views and components</td>
            <td class="px-3 py-2 text-muted-foreground">Automatic</td>
            <td class="px-3 py-2 text-muted-foreground">Registered by the provider under the ui namespace.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Config merge</td>
            <td class="px-3 py-2 text-muted-foreground">Automatic</td>
            <td class="px-3 py-2 text-muted-foreground">mergeConfigFrom reads the package config. Publish it only to customize.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">CSS import and source paths</td>
            <td class="px-3 py-2 text-muted-foreground">Manual</td>
            <td class="px-3 py-2 text-muted-foreground">Add to the theme app.css so Tailwind compiles tokens and utilities.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">JavaScript modules</td>
            <td class="px-3 py-2 text-muted-foreground">Manual</td>
            <td class="px-3 py-2 text-muted-foreground">Call install(Alpine) in the theme app.js.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Alpine, Tailwind, Vite</td>
            <td class="px-3 py-2 text-muted-foreground">Manual</td>
            <td class="px-3 py-2 text-muted-foreground">Install and configure in the theme; the package does not bundle them.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Blade Icons and Lucide</td>
            <td class="px-3 py-2 text-muted-foreground">Automatic dependencies</td>
            <td class="px-3 py-2 text-muted-foreground">Installed by Composer with the package. Optional icons:cache is a production step.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Config publication</td>
            <td class="px-3 py-2 text-muted-foreground">Manual, optional</td>
            <td class="px-3 py-2 text-muted-foreground">wp acorn vendor:publish --tag=weblegko-ui-config.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Playground-only setup</h2>
    <div class="grid gap-3 sm:grid-cols-2">
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <p class="text-sm font-medium text-foreground">Not part of the package</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">
          The viewport scaling script in this Playground layout, the dark mode toggle with localStorage and the
          DDEV docker-compose mount file are Playground examples. They are not shipped by Weblegko UI.
        </p>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <p class="text-sm font-medium text-foreground">For a third-party Sage theme</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">
          The required integration is the Composer install, the Acorn provider discovery, the CSS import with
          source paths, the JavaScript install(Alpine) call and the Vite layout entries. Add scaling or theme
          switching only if your application needs them.
        </p>
      </div>
    </div>
  </section>
</x-playground.docs-page>
