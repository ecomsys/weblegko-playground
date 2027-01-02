<?php

return [
    'title' => 'Setup and Assets',
    'description' => 'Service provider discovery, CSS and JavaScript imports, Vite and Alpine setup in a Sage 11 theme.',
    'codeTitles' => [
        'setup.1' => 'weblegko-ui/composer.json',
        'setup.2' => 'Terminal',
        'setup.3' => 'resources/css/app.css',
        'setup.4' => 'resources/js/app.js',
        'setup.5' => 'Terminal',
        'setup.6' => 'layouts/app.blade.php',
        'setup.7' => 'Terminal',
        'setup.8' => 'vite.config.js',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Service provider and Acorn discovery</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      You do not register the provider manually. The package composer.json declares it in
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">extra.acorn.providers</code>,
      and Acorn discovers it during package discovery:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.1\']" :code="$snippets[\'setup.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      In its boot method, <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Weblegko\\UI\\WeblegkoServiceProvider</code>
      merges package configuration, registers local components from
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>
      under the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">App\\UI\\Components</code>
      namespace and the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::</code>
      Blade prefix, adds <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::switch</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::empty</code> and
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::native-select-optgroup</code>
      aliases, registers the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">twMerge</code>
      attribute macro and the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko:*</code>
      CLI commands. After components are added or removed, the provider clears the Blade cache and rebuilds
      Composer autoload. Install a component before using it:
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:add button</code>.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.2\']" :code="$snippets[\'setup.2\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Run this command when the package is added to an existing project or when Acorn reports that the
      provider is missing. It regenerates the cached package manifest.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Connect CSS</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Core ships raw token and base CSS, not compiled assets. Import
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.css</code>
      from Core and the generated <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.generated.css</code>,
      then add <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;source</code>
      paths for local components in <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>.
      The CLI writes the generated file and imports CSS only for installed components. The example assumes
      the theme is at <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">web/app/themes/&lt;theme&gt;</code>
      and Core is installed in the theme <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">vendor/</code> directory.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.3\']" :code="$snippets[\'setup.3\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.css</code>
      imports <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">tw-animate.css</code>,
      defines the design tokens and custom variants, and contains base styles for tooltips, scroll areas,
      sliders and rem-based border widths. It relies on Tailwind CSS 4 processing; it is not self-contained CSS.
      Component CSS lives in installed components and is imported through the generated CSS file.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Connect JavaScript and Alpine.js</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The theme provides Alpine.js. Core does not import or bundle Alpine; the generated
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">resources/js/weblegko-ui.generated.js</code>
      imports JS modules only for installed components and exports
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">install()</code>.
      Add the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;weblegko-ui</code>
      alias to Vite so the generated file can import the Core runtime.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.4\']" :code="$snippets[\'setup.4\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Install Alpine in the theme if it is missing:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.5\']" :code="$snippets[\'setup.5\']" />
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
    <x-playground.doc-code :title="$codeTitles[\'setup.6\']" :code="$snippets[\'setup.6\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Generated JavaScript imports the Core runtime through
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;weblegko-ui/runtime.js</code>.
      Add the alias to your theme Vite configuration:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.8\']" :code="$snippets[\'setup.8\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Run the theme scripts from the theme directory. The Playground uses Vite with
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">base: \'/app/themes/sage/public/build/\'</code>
      and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;roots/vite-plugin</code>
      for the WordPress editor and theme.json entries. Copy those entries only if your theme uses them.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'setup.7\']" :code="$snippets[\'setup.7\']" />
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
            <td class="px-3 py-2 text-muted-foreground">Local, from the Registry</td>
            <td class="px-3 py-2 text-muted-foreground">Components are installed with wp acorn weblegko:add into app/UI/Components/; the provider registers them under the ui prefix and App\UI\Components namespace.</td>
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
            <td class="px-3 py-2 text-muted-foreground">Import install from weblegko-ui.generated.js and call install(Alpine) in the theme app.js.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Alpine, Tailwind, Vite</td>
            <td class="px-3 py-2 text-muted-foreground">Manual</td>
            <td class="px-3 py-2 text-muted-foreground">Install and configure in the theme; the package does not bundle them.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Blade Icons and Lucide</td>
            <td class="px-3 py-2 text-muted-foreground">Automatic dependencies</td>
            <td class="px-3 py-2 text-muted-foreground">Installed by Composer with Core. The icon component is installed by the CLI from the Registry. Optional icons:cache is a production step.</td>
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
          The required integration is the Composer install of Core, the app/UI/Components/ classmap, Acorn
          provider discovery, component installation with wp acorn weblegko:add, the CSS imports and source paths
          for local components, the @weblegko-ui Vite alias, the install(Alpine) call from generated JS and the
          Vite layout entries. Add scaling or theme switching only if your application needs them.
        </p>
      </div>
    </div>
  </section>',
];
