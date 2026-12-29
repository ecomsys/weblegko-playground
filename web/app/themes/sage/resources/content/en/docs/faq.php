<?php

return [
    'title' => 'FAQ',
    'description' => 'Short answers to common questions about installation, stack support and component usage.',
    'codeTitles' => [],
    'body' => '  <div class="space-y-6">
    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Is Laravel supported?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        No. The package is built for WordPress with Roots Sage 11 and Acorn 6. A Laravel adapter is planned as a
        separate stage and is not available now.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Does Weblegko UI use React?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        No. The library and the Playground contain no React. The reference-shadcn folder is a separate React
        project installed only for studying and comparing the shadcn/ui behavior and markup.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Is the package on Packagist?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Not yet. The only working installation today is a local Composer path repository in the theme
        composer.json. There are no release tags or published versions. See Installation for the current
        commands.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Does the package include Alpine.js or Tailwind CSS?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        No. Alpine.js, Tailwind CSS 4 and Vite are installed and configured in the theme. The package provides
        the component code, CSS source, design tokens and Alpine modules; the theme imports and builds them.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Can I use it without Vite?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Vite is the tested way to build the library assets. The package ships raw CSS processed by Tailwind 4
        and ES module JavaScript files that import each other; it does not ship a prebuilt standalone CSS or
        JavaScript bundle. Another bundler is not documented or tested.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Can I use it without Tailwind CSS 4?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Not as designed. Component markup uses Tailwind utilities and the package CSS contains Tailwind
        directives, custom variants and source paths. Tailwind CSS 4 must process the CSS.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Does it work in a regular WordPress theme without Sage and Acorn?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        It is not supported or tested. The integration relies on Acorn package discovery, the Blade view
        namespace and the Sage Vite setup. A regular theme does not provide these automatically.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Why is there no asChild prop?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        The Blade API is intentionally simpler. Button and Badge accept <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">href</code>
        or <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">as="a"</code>
        to render an anchor with the same styles. Other components use their trigger slot or ordinary markup.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Why do Switch and Empty have different class names?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">switch</code> and
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">empty</code> are reserved
        words in PHP. The classes are <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">SwitchControl</code>
        and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">EmptyState</code>, and
        the Blade aliases keep the tags <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::switch&gt;</code>
        and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::empty&gt;</code>.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">How do I change colors or radius?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Override CSS variables in your theme stylesheet after the package import. Set values in
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">:root</code> for light
        mode and in <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">.dark</code>
        for dark mode. See Styling and Theming.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">How do I add a new button variant?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Publish the config with <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn vendor:publish --tag=weblegko-ui-config</code>
        and add entries to the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">button.variants</code>
        or <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">button.sizes</code> array.
        A key with the same name replaces the built-in classes. See Configuration.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">How many components are available?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        The Playground component manifest contains 70 component pages, grouped into Actions, Forms, Overlays,
        Menus, Navigation, Feedback, Layout, Data Display, Chat, Icons and Addons. Open the
        <a href="{{ \\App\\Support\\PlaygroundUrls::components() }}" class="font-medium text-foreground underline underline-offset-4">component catalog</a>
        to see all of them.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Can I replace a component template with my own file?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        The provider publishes only the config file. Component views are loaded from the package resources
        under the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui</code> namespace;
        there is no documented view publishing or override mechanism. Use the class attribute, CSS variables or
        configuration variants to customize components.
      </p>
    </section>

    <section class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Where are the production icon commands documented?</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Blade Icons provides <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn icons:cache</code>
        and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn icons:clear</code>.
        The manifest is optional and improves production startup by avoiding icon directory scanning. See Icons
        and Production.
      </p>
    </section>
  </div>',
];
