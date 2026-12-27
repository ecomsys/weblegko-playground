<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Breadcrumb shows the path from the site root to the current page. Use it on inner pages so users can see where they are and jump back to a parent section. It contains no JavaScript: Breadcrumb List, Item, Link, Page and Separator are plain semantic markup with Tailwind styles.
  </p>

  <x-playground.example
    title="Basic breadcrumb"
    description="Put Breadcrumb List inside Breadcrumb, then wrap every link or label in Breadcrumb Item. Separate items with Breadcrumb Separator and finish with Breadcrumb Page for the current location."
    note="Breadcrumb renders nav with aria-label=&quot;breadcrumb&quot;, list uses ol/li, and the current page has aria-current=&quot;page&quot;. Breadcrumb Ellipsis shows a more icon with a screen-reader label.">
    <x-slot:preview>
      <x-ui::breadcrumb>
        <x-ui::breadcrumb-list>
          <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Home</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
          <x-ui::breadcrumb-separator />
          <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Components</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
          <x-ui::breadcrumb-separator />
          <x-ui::breadcrumb-item><x-ui::breadcrumb-ellipsis /></x-ui::breadcrumb-item>
          <x-ui::breadcrumb-separator />
          <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Breadcrumb</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
        </x-ui::breadcrumb-list>
      </x-ui::breadcrumb>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::breadcrumb>
  <x-ui::breadcrumb-list>
    <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Home</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
    <x-ui::breadcrumb-separator />
    <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Components</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
    <x-ui::breadcrumb-separator />
    <x-ui::breadcrumb-item><x-ui::breadcrumb-ellipsis /></x-ui::breadcrumb-item>
    <x-ui::breadcrumb-separator />
    <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Breadcrumb</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
  </x-ui::breadcrumb-list>
</x-ui::breadcrumb>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Icons and custom separators"
    description="Breadcrumb Link and Breadcrumb Separator accept slot content. Put an icon inside a link for the home page and pass your own separator text or icon into Breadcrumb Separator when chevrons are not wanted."
    note="Separator is aria-hidden. The default separator is a chevron-right icon, so you only need a slot for a custom separator.">
    <x-slot:preview>
      <div class="space-y-5">
        <x-ui::breadcrumb>
          <x-ui::breadcrumb-list>
            <x-ui::breadcrumb-item>
              <x-ui::breadcrumb-link href="#" class="inline-flex items-center gap-1.5">
                <x-ui::icon name="home" class="size-3.5" />
                <span>Home</span>
              </x-ui::breadcrumb-link>
            </x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator><span class="px-0.5">/</span></x-ui::breadcrumb-separator>
            <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Docs</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator><span class="px-0.5">/</span></x-ui::breadcrumb-separator>
            <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Breadcrumb</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
          </x-ui::breadcrumb-list>
        </x-ui::breadcrumb>
        <x-ui::breadcrumb>
          <x-ui::breadcrumb-list>
            <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Workspace</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator><x-ui::icon name="chevron-right" class="size-3.5 text-muted-foreground" /></x-ui::breadcrumb-separator>
            <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Settings</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator><x-ui::icon name="chevron-right" class="size-3.5 text-muted-foreground" /></x-ui::breadcrumb-separator>
            <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Members</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
          </x-ui::breadcrumb-list>
        </x-ui::breadcrumb>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="space-y-5">
  <x-ui::breadcrumb>
    <x-ui::breadcrumb-list>
      <x-ui::breadcrumb-item>
        <x-ui::breadcrumb-link href="#" class="inline-flex items-center gap-1.5">
          <x-ui::icon name="home" class="size-3.5" />
          <span>Home</span>
        </x-ui::breadcrumb-link>
      </x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator><span class="px-0.5">/</span></x-ui::breadcrumb-separator>
      <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Docs</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator><span class="px-0.5">/</span></x-ui::breadcrumb-separator>
      <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Breadcrumb</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
    </x-ui::breadcrumb-list>
  </x-ui::breadcrumb>
  <x-ui::breadcrumb>
    <x-ui::breadcrumb-list>
      <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Workspace</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator><x-ui::icon name="chevron-right" class="size-3.5 text-muted-foreground" /></x-ui::breadcrumb-separator>
      <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Settings</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator><x-ui::icon name="chevron-right" class="size-3.5 text-muted-foreground" /></x-ui::breadcrumb-separator>
      <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Members</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
    </x-ui::breadcrumb-list>
  </x-ui::breadcrumb>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Long path and collapsing"
    description="Breadcrumb List wraps long paths onto the next line. For narrow layouts, replace middle items with Breadcrumb Ellipsis or shorten the labels so the current page stays visible."
    note="The list uses flex-wrap and wrap-break-word, so long names do not cause horizontal scrolling. Combine Breadcrumb Link with other components, for example a Dropdown Menu, when the user must choose the hidden parent.">
    <x-slot:preview>
      <div class="w-full max-w-md">
        <x-ui::breadcrumb>
          <x-ui::breadcrumb-list>
            <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Home</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator />
            <x-ui::breadcrumb-item><x-ui::breadcrumb-ellipsis /></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator />
            <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Projects</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator />
            <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Website redesign</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
            <x-ui::breadcrumb-separator />
            <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Checkout flow</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
          </x-ui::breadcrumb-list>
        </x-ui::breadcrumb>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="w-full max-w-md">
  <x-ui::breadcrumb>
    <x-ui::breadcrumb-list>
      <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Home</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator />
      <x-ui::breadcrumb-item><x-ui::breadcrumb-ellipsis /></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator />
      <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Projects</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator />
      <x-ui::breadcrumb-item><x-ui::breadcrumb-link href="#">Website redesign</x-ui::breadcrumb-link></x-ui::breadcrumb-item>
      <x-ui::breadcrumb-separator />
      <x-ui::breadcrumb-item><x-ui::breadcrumb-page>Checkout flow</x-ui::breadcrumb-page></x-ui::breadcrumb-item>
    </x-ui::breadcrumb-list>
  </x-ui::breadcrumb>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::breadcrumb',
    'description' => 'renders a navigation landmark with the path to the current page.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root nav element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Breadcrumb List.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::breadcrumb-list</code> — ordered list with flex-wrap, gap and muted text.</li>
        <li><code>x-ui::breadcrumb-item</code> — li wrapper for one link, page or ellipsis.</li>
        <li><code>x-ui::breadcrumb-link</code> — anchor with prop <code>href</code> (default <code>#</code>); accepts icons and other markup in the slot.</li>
        <li><code>x-ui::breadcrumb-page</code> — current page label with <code>role=&quot;link&quot;</code>, <code>aria-disabled=&quot;true&quot;</code> and <code>aria-current=&quot;page&quot;</code>.</li>
        <li><code>x-ui::breadcrumb-separator</code> — <code>li</code> with <code>aria-hidden=&quot;true&quot;</code>; default chevron-right icon, or pass custom content in the slot.</li>
        <li><code>x-ui::breadcrumb-ellipsis</code> — more-horizontal icon with an <code>sr-only</code> label; decorative, not interactive.</li>
      </ul>
      <p class="mt-2">A11y and keyboard: links are native anchors and follow normal Tab order. Breadcrumb itself is a <code>nav</code> with <code>aria-label=&quot;breadcrumb&quot;</code>. Limitations: Breadcrumb Link always renders an anchor with an <code>href</code>; to show text without a link use Breadcrumb Page or a plain span. Breadcrumb Ellipsis is not a button: to make hidden parents reachable, place a Dropdown Menu trigger in an item instead. There is no JavaScript state, events or props beyond <code>href</code> and HTML attributes.</p>',
  ])
</div>
