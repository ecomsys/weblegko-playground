<?php

return [
    'title' => 'Production and Deployment',
    'description' => 'Vite production builds, Composer install, Acorn optimization, caching and package updates.',
    'codeTitles' => [
        'production.1' => 'Terminal',
        'production.2' => 'layouts/app.blade.php',
        'production.3' => 'Terminal',
        'production.4' => 'Terminal',
        'production.5' => 'Terminal',
        'production.6' => 'Terminal',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Build the theme assets</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The package ships raw CSS and JavaScript. The theme Vite build compiles them together with the
      application assets. Run the build in the theme directory during deployment or before committing the
      built assets, depending on your deployment policy.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'production.1\']" :code="$snippets[\'production.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Vite writes the output to the path configured by the theme (the Playground uses
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">public/build/</code>).
      The Blade layout must load the entries with the
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;vite</code>
      directive:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'production.2\']" :code="$snippets[\'production.2\']" />
    <x-playground.note title="Build order">
      Install Composer dependencies before running the Vite build on a clean server. The theme CSS and JS import
      files from <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">vendor/weblegko/ui/</code>,
      so Vite needs the package to be present.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Composer install in production</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Install the theme dependencies without development packages and generate an optimized autoloader:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'production.3\']" :code="$snippets[\'production.3\']" />
    <x-playground.note title="Installing from GitHub before Packagist registration">
      Weblegko UI is published on GitHub at https://github.com/ecomsys/weblegko-ui. Until the package is
      registered on Packagist, install it through a Composer VCS repository instead of a local path repository.
      A path repository points to an absolute local directory and is suitable only for development. For
      production, remove the path repository from the theme composer.json, add the VCS repository, require
      weblegko/ui, and run composer install --no-dev --optimize-autoloader. After the v0.1.0 tag and Packagist
      registration, composer require weblegko/ui will be enough.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Acorn optimization and caches</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Acorn can cache configuration, events, routes, views and the package manifest. Run optimization after
      deployment when the environment is final:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'production.4\']" :code="$snippets[\'production.4\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn optimize</code>
      caches framework metadata and compiled views. Blade Icons provides
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icons:cache</code>
      and Blade Icons registers it for optimization as well. The explicit command is useful when you want to
      control the manifest separately. To clear caches before a rebuild:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'production.5\']" :code="$snippets[\'production.5\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Use
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">WP_ENV=production</code>
      and disable debug output in the production environment. In the Playground, compiled views live under
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">web/app/cache/acorn/framework/views/</code>
      and the cached package manifest files are under
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">web/app/cache/acorn/framework/cache/</code>.
      Clear them after package or provider changes.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Updating the package</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      After changing the package or switching to a published version, update Composer and rebuild the assets:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'production.6\']" :code="$snippets[\'production.6\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      With the current symlink path repository, code changes appear without
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer update</code>
      when the symlink target is mounted. You still need a Vite rebuild for changed CSS or JavaScript and a
      view cache clear for changed Blade templates.
    </p>
    <x-playground.note title="Versioning">
      The package has an unreleased 0.1.0 entry in its own CHANGELOG file and has no release tags yet.
      Use semantic versioning and update the changelog before publishing so consumers can read upgrade notes.
      See the Troubleshooting guide for recovery steps after an update.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Production checklist</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>Composer dependencies installed in the theme; the package source is available at a stable version.</li>
      <li>Vite production build completed and the theme layout loads the built entries.</li>
      <li>Acorn optimization and caches warmed after the final config.</li>
      <li>Optional Blade Icons manifest generated with icons:cache.</li>
      <li>Debug mode disabled and no diagnostic comments visible in the page source.</li>
      <li>Dark mode, focus styles and keyboard interaction checked in the production build.</li>
      <li>Package documentation and CHANGELOG available for the deployed version.</li>
    </ul>
  </section>',
];
