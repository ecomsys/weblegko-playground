<?php

return [
    'title' => 'Installation',
    'description' => 'Requirements, Composer installation and verification steps for a Sage 11 theme.',
    'codeTitles' => [
        'installation.1' => 'composer.json (theme)',
        'installation.2' => 'Terminal',
        'installation.3' => 'Terminal',
        'installation.4' => 'Terminal',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">System requirements</h2>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Requirement</th>
            <th class="px-3 py-2 font-medium">Version</th>
            <th class="px-3 py-2 font-medium">Source</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">PHP</td>
            <td class="px-3 py-2 text-muted-foreground">^8.4</td>
            <td class="px-3 py-2 text-muted-foreground">Declared in <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui/composer.json</code>.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">WordPress</td>
            <td class="px-3 py-2 text-muted-foreground">Tested with 7.2</td>
            <td class="px-3 py-2 text-muted-foreground">The package does not declare a WordPress version constraint.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Roots Sage</td>
            <td class="px-3 py-2 text-muted-foreground">11</td>
            <td class="px-3 py-2 text-muted-foreground">The supported theme stack.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Acorn</td>
            <td class="px-3 py-2 text-muted-foreground">^6.0</td>
            <td class="px-3 py-2 text-muted-foreground">Required by the Sage theme composer.json.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Composer</td>
            <td class="px-3 py-2 text-muted-foreground">2.x</td>
            <td class="px-3 py-2 text-muted-foreground">Installs the package and its dependencies.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Node.js</td>
            <td class="px-3 py-2 text-muted-foreground">&gt;=22.13.0</td>
            <td class="px-3 py-2 text-muted-foreground">Declared in the Playground theme package.json for Vite.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Tailwind CSS</td>
            <td class="px-3 py-2 text-muted-foreground">^4.0.0</td>
            <td class="px-3 py-2 text-muted-foreground">With <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;tailwindcss/vite</code> in the theme.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Vite</td>
            <td class="px-3 py-2 text-muted-foreground">^8.0.0</td>
            <td class="px-3 py-2 text-muted-foreground">Playground theme version. The theme builds library CSS and JS.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Alpine.js</td>
            <td class="px-3 py-2 text-muted-foreground">^3.17.6</td>
            <td class="px-3 py-2 text-muted-foreground">Provided by the theme. The package does not bundle Alpine.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Before you install</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Your project must already have a working WordPress + Roots Sage 11 theme with Acorn 6. The theme
      composer.json must require <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">roots/acorn</code>,
      and the theme must have Tailwind CSS 4, Alpine.js and Vite set up. Weblegko UI Core does not install these
      theme dependencies. Components themselves are installed separately from the Registry into
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>.
    </p>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Core requires the following Composer libraries, and Composer installs them automatically:
    </p>
    <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">illuminate/support ^12.0 || ^13.0</code> and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">illuminate/view ^12.0 || ^13.0</code> — base classes, Blade components and views.</li>
      <li><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">blade-ui-kit/blade-icons ^1.9</code> — SVG rendering helper.</li>
      <li><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">mallardduck/blade-lucide-icons ^2.0</code> — Lucide icon set.</li>
      <li><code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">tales-from-a-dev/tailwind-merge-php ^0.5</code> — Tailwind class merging.</li>
    </ul>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Install the package</h2>
    <x-playground.note title="Current installation method">
      Weblegko UI is not published on Packagist yet. The Composer package
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko/ui</code> contains only Core:
      provider, runtime, CSS tokens, CLI and the Registry loader. Component sources are shipped by a separate
      GitHub Registry. The Registry is published and Core uses
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">github:ecomsys/weblegko-registry@main</code>
      by default; a local path is set with
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">WEBLEGKO_UI_REGISTRY_URL</code>
      only for development and checks.
      There is no published Core version or VCS tag yet, so a normal
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer require weblegko/ui</code>
      from Packagist does not work.
    </x-playground.note>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Add the Core location to the repositories section of your theme composer.json and add a classmap for local
      components at <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>.
      Use an absolute path to the folder that contains the package composer.json (the
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui</code> directory).
      The symlink option keeps Core linked from its source directory during development. Component sources are
      not in the Composer package; the CLI installs them from the Registry.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'installation.1\']" :code="$snippets[\'installation.1\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Run Composer inside the Sage theme directory, then install the components you need from the Registry:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'installation.2\']" :code="$snippets[\'installation.2\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The theme composer.json in the Playground also sets
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">"minimum-stability": "dev"</code>
      and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">"prefer-stable": true</code>.
      The explicit <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;dev</code>
      constraint allows the dev version of Core. If you later install Core from a VCS repository with a version
      tag, replace the path repository and use the released version constraint. The
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko:add dialog</code> command
      installs its dependencies (<code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">button</code>,
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icon</code>) into
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>,
      writes the lock and rebuilds generated files. Local component files can be edited; a Composer update of
      Core does not overwrite them.
    </p>
    <x-playground.note title="DDEV and symlink">
      If the project runs in DDEV and the theme uses a symlinked path repository, mount the package folder into
      the web container at the same absolute path. Otherwise the symlink inside the container points to a path
      that does not exist. If you use a local Registry, mount that directory too. The Playground uses
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">.ddev/docker-compose.weblegko-ui.yaml</code>
      for this.
    </x-playground.note>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Verify the installation</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Check that Composer installed Core, local components are in
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code>,
      and generated files match the lock file. Use
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn</code> through WP-CLI;
      in DDEV prefix the command with <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ddev</code>.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'installation.3\']" :code="$snippets[\'installation.3\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      If the provider was installed after Acorn cached the package manifest, refresh package discovery and
      clear the compiled views:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'installation.4\']" :code="$snippets[\'installation.4\']" />
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Next, connect Core CSS, generated CSS and JavaScript in your theme Vite build. The Setup guide shows
      the exact imports, the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">@weblegko-ui</code>
      alias and the service provider behavior.
    </p>
    <div class="flex flex-wrap gap-2">
      <x-ui::button as="a" href="{{ \\App\\Support\\PlaygroundUrls::docs(\'setup\') }}" variant="outline">
        Continue to Setup
        <x-ui::icon name="arrow-right" data-icon="inline-end" />
      </x-ui::button>
    </div>
  </section>',
];
