<x-playground.docs-page
  title="Icons"
  description="Rendering Lucide icons with x-ui::icon, Blade Icons and production icon caching."
>
  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Blade Icons and Lucide</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI uses two Composer dependencies for icons:
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">blade-ui-kit/blade-icons</code>
      provides the SVG helper and icon sets, and
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">mallardduck/blade-lucide-icons</code>
      adds the Lucide icon set. Both are installed automatically with the package.
    </p>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The Playground publishes the Blade Icons config with
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">components.disabled = true</code>,
      so Blade Icons does not register one Blade component for every icon in the set. The
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">svg()</code>
      helper still works. Weblegko UI renders icons through its own
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">x-ui::icon</code> adapter.
    </p>
    <x-playground.doc-code title="Blade">
@verbatim
<x-ui::icon name="activity" />
<x-ui::icon name="arrow-right" class="size-4" />
<x-ui::icon name="plus" size="5" />
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Pass the Lucide name in kebab-case. The component applies
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">Str::kebab()</code>
      to the name and prefixes it with the configured prefix, which is
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">lucide</code>
      by default. An already prefixed name such as <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">lucide-arrow-right</code>
      is not prefixed twice. Use the <a href="{{ home_url('/components/icon/') }}" class="font-medium text-foreground underline underline-offset-4">Icon component page</a>
      to search the installed Lucide catalog.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">x-ui::icon API</h2>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[36rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Prop or attribute</th>
            <th class="px-3 py-2 font-medium">Type</th>
            <th class="px-3 py-2 font-medium">Default</th>
            <th class="px-3 py-2 font-medium">Behavior</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">name</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">string</td>
            <td class="px-3 py-2 text-muted-foreground">required</td>
            <td class="px-3 py-2 text-muted-foreground">Lucide icon name. CamelCase or kebab-case is converted with Str::kebab().</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">class</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">string</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">size-4</td>
            <td class="px-3 py-2 text-muted-foreground">Merged with the size prop and with any class attribute using Tailwind Merge.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">size</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">string|null</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">null</td>
            <td class="px-3 py-2 text-muted-foreground">Adds the class size-{value}, for example size="5" gives size-5.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">strokeWidth</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">string|null</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">null</td>
            <td class="px-3 py-2 text-muted-foreground">Sets the SVG stroke-width attribute if it is not already set.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">aria-label, title</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">string</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">—</td>
            <td class="px-3 py-2 text-muted-foreground">A non-empty label or title makes the icon accessible and sets aria-hidden="false" unless you set aria-hidden explicitly.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-foreground">aria-hidden</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">boolean|string</td>
            <td class="whitespace-nowrap px-3 py-2 font-mono text-xs text-muted-foreground">true</td>
            <td class="px-3 py-2 text-muted-foreground">Default is aria-hidden="true" when no label or title is given. Pass it explicitly to override.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Sizes and accessibility</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Icons use a 24 by 24 viewBox and scale with Tailwind size utilities. Use
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">size-*</code>
      classes instead of width and height attributes. Decorative icons inside a labeled button should stay
      hidden from assistive technology. An icon-only button needs an accessible name on the button itself:
    </p>
    <x-playground.doc-code title="Blade">
@verbatim
<x-ui::button size="icon" aria-label="Add item">
    <x-ui::icon name="plus" />
</x-ui::button>

<x-ui::icon name="circle-info" class="size-5" aria-label="Information" />

<x-ui::icon name="circle-info" class="size-5" title="Information" />
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      When an icon name is not found or the SVG helper is unavailable, the component returns an empty string
      in production. When <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">app.debug</code>
      is enabled it returns an HTML comment with the diagnostic message instead of throwing an exception.
      Check the browser source or the debug comment if an icon is missing.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Icon configuration and caching</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      The icon prefix in Weblegko UI comes from
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">config/weblegko-ui.php</code>
      under <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icon.prefix</code>,
      default <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">lucide</code>.
      It must match the prefix of the Lucide set in
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">config/blade-lucide-icons.php</code>,
      which also defaults to <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">lucide</code>.
    </p>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Blade Icons scans icon directories by default. In production you can generate a manifest once after
      deployment to avoid directory scanning on requests:
    </p>
    <x-playground.doc-code title="Terminal">
@verbatim
wp acorn icons:cache
wp acorn icons:clear
@endverbatim
    </x-playground.doc-code>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icons:cache</code>
      writes the Blade Icons manifest. <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">icons:clear</code>
      removes it. Both commands are provided by Blade Icons through Acorn and are optional; rendering works
      without the cached manifest. Rebuild it when the installed icon packages change.
    </p>
  </section>
</x-playground.docs-page>
