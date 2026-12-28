<?php

return [
    'title' => 'Theming',
    'description' => 'Light and dark palettes, brand colors, radius and the theme toggle in a Sage theme.',
    'codeTitles' => [
        'theming.1' => 'HTML',
        'theming.2' => 'Before styles (layouts/app.blade.php)',
        'theming.3' => 'Toggle handler (resources/js/app.js)',
        'theming.4' => 'resources/css/app.css',
        'theming.5' => 'config/weblegko-ui.php',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Light and dark themes</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI ships two palettes in <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.css</code>:
      light values in <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">:root</code>
      and dark values in <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">.dark</code>.
      The library defines a custom <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">dark</code>
      variant as <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&amp;:is(.dark *)</code>,
      so dark utility classes apply to elements inside an ancestor with the
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">dark</code> class.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'theming.1\']" :code="$snippets[\'theming.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The library does not include a theme toggle and does not read
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">prefers-color-scheme</code>
      automatically. Your theme decides when to add or remove the
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">dark</code> class.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Theme toggle in the Playground</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The Playground stores the choice in <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">localStorage</code>
      under <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">playground-theme</code>.
      A small inline script restores the class before the page renders, and the header button toggles it.
      This is a Playground example only; the package does not ship it.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'theming.2\']" :code="$snippets[\'theming.2\']" />
    <x-playground.doc-code :title="$codeTitles[\'theming.3\']" :code="$snippets[\'theming.3\']" />
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Customize colors and radius</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Override the CSS variables after the library import in your theme CSS. Set both
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">:root</code>
      and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">.dark</code>
      when a change must work in both palettes.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'theming.4\']" :code="$snippets[\'theming.4\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The components read colors only through tokens, so overriding a token changes all components at once.
      The radius scale derives from <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">--radius</code>.
      To change only one component, pass a Tailwind class (for example
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">class="bg-emerald-600"</code>)
      or add a named variant in the package configuration.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Component variants and dark mode</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Built-in variants include dark mode classes where needed. The default palette uses neutral colors and
      a single primary color; the dark palette flips the surface colors and adjusts the primary and ring.
      If you add a custom variant in <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">config/weblegko-ui.php</code>,
      include dark mode classes with Tailwind\'s <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">dark:</code>
      variant:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'theming.5\']" :code="$snippets[\'theming.5\']" />
    <x-playground.note>
      The exact variable list and default values live in
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui/resources/css/weblegko-ui.css</code>.
      Change tokens there by overriding them in your theme CSS; do not edit files in vendor.
    </x-playground.note>
  </section>',
];
