<?php

return [
    'title' => 'Troubleshooting',
    'description' => 'Practical checks and fixes for installation, styles, JavaScript, icons and Acorn caches.',
    'codeTitles' => [
        'troubleshooting.1' => 'Terminal',
        'troubleshooting.2' => 'Terminal (Playground)',
    ],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Quick diagnostic commands</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Start with these checks from the theme directory. In DDEV, prefix WP-CLI commands with
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ddev</code>.
    </p>
    <x-playground.doc-code :title="$codeTitles[\'troubleshooting.1\']" :code="$snippets[\'troubleshooting.1\']" />
  </section>

  <section class="space-y-4">
    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Components do not render</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Symptoms: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::button&gt;</code>
        prints nothing, throws a component-not-found error, or the page shows the literal tag.
      </p>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Check the tag prefix. The Blade prefix is <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::</code>, written as <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;x-ui::button&gt;</code>. Write <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;ui::button&gt;</code> only if you use the Blade component tag syntax without the x- prefix in a different context.</li>
        <li>Confirm the package is installed and the provider is discovered: run <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer show weblegko/ui</code> and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn package:discover</code>.</li>
        <li>Clear compiled views. Blade caches old compiled templates after package changes: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn view:clear</code>.</li>
        <li>In the Playground, remove the compiled views and cached package files if the command is not enough (see the commands at the end of this page).</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Blade namespace errors</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Messages such as “No hint path defined for [ui]” or “Unable to find component” mean the
        <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui</code>
        view namespace was not registered in the current request.
      </p>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Check that the provider is loaded. The package composer.json must contain <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">extra.acorn.providers</code> with <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Weblegko\\UI\\WeblegkoServiceProvider</code>.</li>
        <li>Run <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn package:discover</code> and then <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn view:clear</code>.</li>
        <li>Check the autoloader after changing the package composer.json or moving the package: run <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer dump-autoload</code> in the theme directory.</li>
        <li>Make sure a stale config cache does not point to a different provider list: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn config:clear</code>.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Service provider does not load</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        The provider is registered automatically by Acorn. Manual provider registration in a theme is not
        part of the documented setup.
      </p>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Verify the theme composer.json requires <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">roots/acorn ^6.0</code> and runs the Acorn post-autoload-dump script.</li>
        <li>Verify <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">vendor/weblegko/ui/composer.json</code> has the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">extra.acorn.providers</code> entry.</li>
        <li>Run <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer dump-autoload</code> and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn package:discover</code>.</li>
        <li>Confirm Acorn itself runs: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn about</code> must show the Acorn and Laravel versions. If it fails, the problem is in Acorn or WordPress bootstrap, not in the package.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Component is not installed</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Symptom: Blade reports that it cannot find <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">ui::button</code>,
        or class <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">App\UI\Components\Button\Button</code> is not found.
      </p>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Install the component from the Registry: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:add button</code>. For a component with dependencies, install it directly, for example <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:add dialog</code>.</li>
        <li>Check the files in <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code> and the status with <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:status --check</code>.</li>
        <li>Make sure the theme composer.json has the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/</code> classmap; after manual changes run <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer dump-autoload</code> and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn view:clear</code>.</li>
        <li>If the Registry is unavailable, check <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">WEBLEGKO_UI_REGISTRY_URL</code> or the local Registry directory.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">CSS does not apply</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Symptoms: components render unstyled, icons are huge or layout classes do nothing.
      </p>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Check that <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">resources/css/app.css</code> imports Core CSS <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">../../vendor/weblegko/ui/resources/css/weblegko-ui.css</code> and the generated file <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">./weblegko-ui.generated.css</code>. Adjust the relative path if the theme vendor directory is located elsewhere.</li>
        <li>Check the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;source</code> paths for local components <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app/UI/Components/**/*.{blade.php,php,js}</code>. If the generated file is stale, run <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:sync</code>.</li>
        <li>Confirm the layout includes <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;vite([\'resources/css/app.css\'])</code> or the matching Vite entries.</li>
        <li>Rebuild assets: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">npm run build</code>. In development, make sure the Vite dev server is running.</li>
        <li>If the browser reports “Unable to locate file in Vite manifest”, the production manifest is missing or old. Rebuild the assets and reload the page.</li>
        <li>If WordPress or theme.json styles override utilities, inspect the CSS order and specificity in the browser. In the Playground the Tailwind utilities import is unlayered so it can override WordPress block styles.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">JavaScript does not work</h2>
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
        Symptoms: dialogs, menus, tabs, switches or tooltips render but do not open or toggle; the console
        reports Alpine errors or an unknown Alpine data component such as <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">uiDialog</code>.
      </p>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Check that <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">resources/js/app.js</code> imports <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">./weblegko-ui.generated.js</code> and calls <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">install(Alpine)</code> before <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Alpine.start()</code>.</li>
        <li>Make sure Vite has the <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;weblegko-ui</code> alias pointing to <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">vendor/weblegko/ui/resources/js</code>, and that generated JS imports the component (run <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn weblegko:sync</code> if needed).</li>
        <li>Make sure Alpine is installed: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">npm install alpinejs</code>. The package does not bundle Alpine.</li>
        <li>Load Alpine only once. A second Alpine bundle on the same page causes duplicate initialization and data errors.</li>
        <li>Rebuild the theme JS after changing imports: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">npm run build</code>.</li>
        <li>Open the browser console and read the first error. Fix that error before checking other components.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Icons do not appear</h2>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Check the icon name against the catalog: use <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">arrow-right</code>, not the old or misspelled name. Open <a href="{{ \\App\\Support\\PlaygroundUrls::component(\'icon\') }}" class="font-medium text-foreground underline underline-offset-4">the Icon page</a> to search installed names.</li>
        <li>Check the prefix. The default <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">weblegko-ui.icon.prefix</code> and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">blade-lucide-icons.prefix</code> must both be <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">lucide</code> unless you changed both.</li>
        <li>Check that the Composer packages are present: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer show blade-ui-kit/blade-icons</code> and <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer show mallardduck/blade-lucide-icons</code>.</li>
        <li>Clear and rebuild the icon manifest when it is stale: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn icons:clear</code>, then <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn icons:cache</code>.</li>
        <li>The Icon component returns an empty string on failure. With <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app.debug</code> enabled it emits an HTML comment with the reason. A missing icon usually means a wrong name or missing SVG helper.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Tailwind class conflicts</h2>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Pass your classes through the component <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">class</code> attribute. Component views merge it with defaults using tailwind-merge.</li>
        <li>Use the same modifier for state classes. To replace <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">data-[side=right]:right-0</code>, pass <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">data-[side=right]:right-4</code>.</li>
        <li>Check that the class is present in compiled CSS. Classes generated only inside configuration values may need an extra <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&#64;source</code> path or a direct occurrence in a scanned file.</li>
        <li>Check the CSS import order. A later stylesheet from the theme or a plugin with higher specificity can override the utility.</li>
        <li>Avoid <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">!important</code> overrides as a first fix; they make later customization harder.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Acorn errors</h2>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Clear cached framework files and re-run discovery: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn optimize:clear</code>, <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn package:discover</code>.</li>
        <li>If only views fail, run <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn view:clear</code>.</li>
        <li>If configuration is cached and behaves unexpectedly, run <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn config:clear</code>.</li>
        <li>Read the first PHP exception in the WordPress debug log or the Acorn output. A broken Blade template or a missing Composer class usually names the exact file.</li>
        <li>After a package update, run <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">composer dump-autoload</code> if classes were added or removed.</li>
      </ul>
    </div>

    <div class="space-y-2">
      <h2 class="text-base font-semibold tracking-tight text-foreground">Problems after an update</h2>
      <ul class="max-w-3xl list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-muted-foreground">
        <li>Update Composer, rebuild Vite assets, then clear Acorn caches in that order.</li>
        <li>For the path repository, remember that code changes appear immediately through the symlink, but CSS and JS changes still require <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">npm run build</code>.</li>
        <li>Clear compiled Blade views after template changes: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn view:clear</code>. In the Playground you can also delete <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">web/app/cache/acorn/framework/views/*.php</code>.</li>
        <li>Check the icon manifest after dependency updates: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn icons:clear</code> then <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">wp acorn icons:cache</code>.</li>
        <li>The package has no CHANGELOG yet. Until one is added, compare the package files and API Reference pages after upgrading.</li>
      </ul>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Full cache reset in the Playground</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The Playground stores Acorn caches under its Bedrock application directory. If WP-CLI is unavailable or a
      stale provider manifest remains, remove the cache files manually:
    </p>
    <x-playground.doc-code :title="$codeTitles[\'troubleshooting.2\']" :code="$snippets[\'troubleshooting.2\']" />
  </section>',
];
