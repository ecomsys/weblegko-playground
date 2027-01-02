<?php

return [
    'title' => 'Configuration',
    'description' => 'The package config file, every available key, publishing and the real customization mechanisms.',
    'codeTitles' => [
        'configuration.1' => 'Terminal',
        'configuration.2' => 'Terminal',
        'configuration.3' => 'config/weblegko-ui.php',
        'configuration.4' => 'Blade',
        'configuration.5' => 'resources/css/app.css',
        'configuration.6' => 'config/weblegko-ui.php',
        'configuration.7' => 'config/weblegko-ui.php',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Configuration file</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The package config lives at
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui/config/weblegko-ui.php</code>.
      The service provider merges it into the application config under the key
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui</code>
      with <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">mergeConfigFrom()</code>.
      The defaults are small and cover extra variants, the icon prefix and tailwind-merge class groups.
    </p>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[40rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Key</th>
            <th class="px-3 py-2 font-medium">Default</th>
            <th class="px-3 py-2 font-medium">Used by</th>
            <th class="px-3 py-2 font-medium">Effect</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">button.variants</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">Button</td>
            <td class="px-3 py-2 text-muted-foreground">Adds or replaces variant classes. Built-in keys: default, outline, secondary, ghost, destructive, link.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">button.sizes</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">Button</td>
            <td class="px-3 py-2 text-muted-foreground">Adds or replaces size classes. Built-in keys: default, xs, sm, lg, icon, icon-xs, icon-sm, icon-lg.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">badge.variants</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">Badge</td>
            <td class="px-3 py-2 text-muted-foreground">Adds or replaces Badge variant classes. Built-in keys: default, secondary, destructive, outline, ghost, link.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">alert.variants</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">Alert</td>
            <td class="px-3 py-2 text-muted-foreground">Adds or replaces Alert variant classes. Built-in keys: default, destructive.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">toggle.variants</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">Toggle</td>
            <td class="px-3 py-2 text-muted-foreground">Adds or replaces Toggle variant classes. Built-in keys: default, outline.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">toggle.sizes</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">Toggle</td>
            <td class="px-3 py-2 text-muted-foreground">Adds or replaces Toggle size classes. Built-in keys: default, sm, lg.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">icon.prefix</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">\'lucide\'</code></td>
            <td class="px-3 py-2 text-muted-foreground">Icon</td>
            <td class="px-3 py-2 text-muted-foreground">Prefix added to the icon name before it is passed to svg(). Keep it equal to the Lucide set prefix.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">class_groups</td>
            <td class="px-3 py-2 text-muted-foreground"><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">[]</code></td>
            <td class="px-3 py-2 text-muted-foreground">ClassNames</td>
            <td class="px-3 py-2 text-muted-foreground">Additional tailwind-merge class groups in tailwind-merge configuration format.</td>
          </tr>
        </tbody>
      </table>
    </div>
    <x-playground.note>
      The exact config array in
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">config/weblegko-ui.php</code>
      also mentions that extra classes are merged over built-in defaults. This happens in
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Component::resolveVariant()</code>
      with <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">array_merge($defaults, $custom)</code>,
      so a custom key with the same name replaces the built-in classes for that variant or size.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Publish the configuration</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The provider publishes only the config file, with the tag
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui-config</code>.
      Run the publish command in the Sage project:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.1\']" :code="$snippets[\'configuration.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The file is copied to your theme
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">config/weblegko-ui.php</code>.
      Edit that copy. If configuration is cached in production, clear it and rebuild:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.2\']" :code="$snippets[\'configuration.2\']" />
    <x-playground.note title="CSS and JavaScript are not published">
      The provider has no asset publishing tag for CSS or JS. The theme imports Core CSS and runtime from the
      Composer package through Vite; do not edit files in vendor. Installed components live in
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>,
      and their Blade, CSS and JS files can be edited directly. Generated files are rebuilt with
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:sync</code>.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Add custom variants</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Extend Button with a brand variant and an extra-large size in the published config:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.3\']" :code="$snippets[\'configuration.3\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Use the new names in Blade:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.4\']" :code="$snippets[\'configuration.4\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Tailwind scans the theme files during the Vite build. If you add a variant in the config and its classes
      do not appear in the compiled CSS, add the theme config path to your Tailwind source paths:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.5\']" :code="$snippets[\'configuration.5\']" />
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Icon prefix configuration</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The Icon component uses <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icon.prefix</code>
      to build the SVG name passed to Blade Icons. The Lucide package has its own prefix in
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">config/blade-lucide-icons.php</code>,
      which defaults to <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">lucide</code>.
      Change both values together if you rename the set prefix. The icon file names come from
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">mallardduck/blade-lucide-icons</code>.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.6\']" :code="$snippets[\'configuration.6\']" />
    <x-playground.note>
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icon.prefix</code> is the only
      icon setting in the package config. The key <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icon.set</code>
      was removed because the Icon component never read it.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Tailwind Merge class groups</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The class names helper accepts extra tailwind-merge groups through
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">class_groups</code>.
      The value uses the tailwind-merge configuration format:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'configuration.7\']" :code="$snippets[\'configuration.7\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      This tells the merger that <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">my-size-sm</code>
      and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">my-size-lg</code>
      belong to the same group, so a later class replaces the earlier one.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Other customization mechanisms</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>CSS variables in the theme for colors, radius and surfaces. See Styling and Theming.</li>
      <li>The class attribute on any component for one-off Tailwind overrides.</li>
      <li>Blade Icons configuration files for the imported icon sets. They belong to the icon packages, not to Weblegko UI.</li>
      <li>Tailwind source paths and Vite entries in the theme for building the library CSS and JS together with your application.</li>
      <li>Theme layout and JavaScript for dark mode switching and optional viewport scaling.</li>
    </ul>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      There is no runtime JavaScript config object and no separate theme config file. Build-time behavior is
      controlled by the Blade templates, CSS tokens and Alpine modules imported from the package.
    </p>
  </section>',
];
