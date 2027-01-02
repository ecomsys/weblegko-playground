<?php

return [
    'title' => 'Introduction',
    'description' => 'What Weblegko UI is, what it provides and which projects it supports today.',
    'codeTitles' => [
        'introduction.1' => 'First component',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">What is Weblegko UI?</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI is a standalone Composer package named
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko/ui</code>
      with the PHP namespace
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Weblegko\\UI\\</code>.
      Core provides the infrastructure for Blade UI components in WordPress projects built on Roots Sage 11 and
      Acorn 6, while component sources are installed into the theme from a separate Registry. The components
      follow the design, variants, markup conventions and behavior of
      <a href="https://ui.shadcn.com" class="font-medium text-foreground underline underline-offset-4">shadcn/ui</a>.
    </p>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Core contains the provider, CSS design tokens, Alpine.js runtime, CLI and Registry loader. Installed
      components (PHP classes, Blade templates, CSS and JS) live in
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>
      and belong to the project. The library does not use React. React appears only in the reference-shadcn
      folder of the repository, which is used for comparison during development.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'introduction.1\']" :code="$snippets[\'introduction.1\']" />
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Purpose and advantages</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>Server-side rendering. PHP builds the markup, and the browser receives complete HTML with component classes already merged.</li>
      <li>Familiar API. Components use <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">variant</code>, <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">size</code>, <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">class</code> and subcomponents as in shadcn/ui.</li>
      <li>Predictable class merging. The Tailwind Merge helper removes conflicting classes before rendering, so your class always applies last.</li>
      <li>Shared design tokens. Colors, radii and surfaces come from CSS variables, with light and dark palettes.</li>
      <li>Interactive modules. Dialogs, menus, tabs, accordions, popovers, tooltips and pickers include Alpine.js behavior, focus handling and keyboard control.</li>
      <li>Lucide icons. The icon component renders inline SVG icons on the server through Blade Icons.</li>
      <li>Simple installation. Composer installs the package and Acorn discovers the service provider automatically.</li>
    </ul>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Technologies and architecture</h2>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Layer</th>
            <th class="px-3 py-2 font-medium">Technology</th>
            <th class="px-3 py-2 font-medium">Role</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Runtime</td>
            <td class="px-3 py-2 text-muted-foreground">PHP 8.4+, WordPress, Roots Sage 11, Acorn 6</td>
            <td class="px-3 py-2 text-muted-foreground">Runs the service provider, Blade compiler and component classes.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Templates</td>
            <td class="px-3 py-2 text-muted-foreground">Blade</td>
            <td class="px-3 py-2 text-muted-foreground">Renders components through the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui</code> namespace.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Styling</td>
            <td class="px-3 py-2 text-muted-foreground">Tailwind CSS 4, tw-animate.css</td>
            <td class="px-3 py-2 text-muted-foreground">Compiles utility classes and CSS tokens. The theme supplies the Tailwind build.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Interaction</td>
            <td class="px-3 py-2 text-muted-foreground">Alpine.js, Vanilla JavaScript</td>
            <td class="px-3 py-2 text-muted-foreground">State, focus and keyboard behavior. Alpine is provided by the theme.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Class merging</td>
            <td class="px-3 py-2 text-muted-foreground">tales-from-a-dev/tailwind-merge-php</td>
            <td class="px-3 py-2 text-muted-foreground">Merges default and user Tailwind classes on the server.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Icons</td>
            <td class="px-3 py-2 text-muted-foreground">blade-ui-kit/blade-icons, mallardduck/blade-lucide-icons</td>
            <td class="px-3 py-2 text-muted-foreground">Loads Lucide SVG files and renders them through <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">x-ui::icon</code>.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Assets</td>
            <td class="px-3 py-2 text-muted-foreground">Vite, Composer</td>
            <td class="px-3 py-2 text-muted-foreground">Vite bundles the theme CSS and JavaScript that import the library files. Composer installs the package.</td>
          </tr>
        </tbody>
      </table>
    </div>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The service provider is registered through Acorn package discovery in the Core composer.json.
      It registers local components from app/UI/Components/, merges the Core configuration and exposes the
      weblegko:* CLI commands. The theme imports Core CSS and runtime, generated files and local components
      through Vite.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Suitable projects</h2>
    <div class="grid gap-3 sm:grid-cols-2">
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <p class="text-sm font-medium text-foreground">Supported today</p>
        <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
          <li>WordPress with Roots Sage 11 and Acorn 6.</li>
          <li>A theme with Tailwind CSS 4, Vite and Alpine.js.</li>
          <li>PHP 8.4 or newer.</li>
          <li>Projects that want Blade components with shadcn/ui-like API.</li>
        </ul>
      </div>
      <div class="rounded-xl border border-border bg-muted/30 p-4">
        <p class="text-sm font-medium text-foreground">Not supported or not tested</p>
        <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
          <li>Laravel. A separate Laravel adapter is planned.</li>
          <li>Plain WordPress themes without Sage and Acorn.</li>
          <li>Projects without Tailwind CSS 4 or Vite.</li>
          <li>React applications. React is only in reference-shadcn.</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Current status</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI is in active development. The Playground in this project contains 99 component pages,
      each with examples and an API Reference. Components marked as checked were verified in the real
      WordPress Playground with a browser, including rendering, interaction, keyboard control, light and
      dark themes and the browser console.
    </p>
    <x-playground.note title="Before publication">
      Core is not published on Packagist yet and has no VCS release tags, so Core installation uses a local
      Composer path repository. The component Registry is published by default at
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">github:ecomsys/weblegko-registry@main</code>;
      a local path is set through
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">WEBLEGKO_UI_REGISTRY_URL</code>
      only for development and checks.
      See the Installation guide for the available steps and the Production guide for the current deployment
      limitations.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Where to go next</h2>
    <div class="grid gap-3 sm:grid-cols-2">
      <a href="{{ \\App\\Support\\PlaygroundUrls::components() }}" class="rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <p class="text-sm font-medium text-foreground">Component catalog</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">Browse all 99 components and open the API Reference of each one.</p>
      </a>
      <a href="{{ \\App\\Support\\PlaygroundUrls::docs(\'installation\') }}" class="rounded-xl border border-border bg-muted/30 p-4 transition-colors hover:bg-muted/50">
        <p class="text-sm font-medium text-foreground">Installation</p>
        <p class="mt-1 text-sm leading-relaxed text-muted-foreground">Check requirements and add the package to a Sage 11 theme.</p>
      </a>
    </div>
  </section>',
];
