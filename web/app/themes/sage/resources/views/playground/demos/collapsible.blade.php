<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Collapsible shows or hides one region of content from a trigger you design yourself. Use it for order summaries, extra filters, details panels or any place where a small part of the page should be expandable. Unlike Accordion it has no built-in styling and no icon, so you control the trigger markup completely.
  </p>

  <x-playground.example
    title="Basic collapsible"
    description="Wrap the trigger and the content in Collapsible. Collapsible Trigger is a button, and Collapsible Content is shown when the collapsible is open. Give the trigger your own classes to match the surrounding interface."
    note="The trigger gets aria-expanded and data-state=&quot;open|closed&quot;. Content toggles with x-show and keeps its DOM while closed.">
    <x-slot:preview>
      <x-ui::collapsible class="w-full max-w-sm space-y-2">
        <div class="flex items-center justify-between gap-4">
          <span class="text-sm font-semibold">Order #4189</span>
          <x-ui::collapsible-trigger class="inline-flex h-7 items-center justify-center rounded-lg px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Toggle</x-ui::collapsible-trigger>
        </div>
        <div class="text-sm">Status: Shipped</div>
        <x-ui::collapsible-content class="text-sm text-muted-foreground">Items: 3 · Total: $42.00</x-ui::collapsible-content>
      </x-ui::collapsible>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::collapsible class="w-full max-w-sm space-y-2">
  <div class="flex items-center justify-between gap-4">
    <span class="text-sm font-semibold">Order #4189</span>
    <x-ui::collapsible-trigger class="inline-flex h-7 items-center justify-center rounded-lg px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Toggle</x-ui::collapsible-trigger>
  </div>
  <div class="text-sm">Status: Shipped</div>
  <x-ui::collapsible-content class="text-sm text-muted-foreground">Items: 3 · Total: $42.00</x-ui::collapsible-content>
</x-ui::collapsible>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Open by default"
    description="Set open to true to show the content on first render. This is useful for details that most users need, while still allowing them to collapse the section."
    note="open only sets the initial state. The component keeps its state internally and has no change event or external setter.">
    <x-slot:preview>
      <x-ui::collapsible :open="true" class="w-full max-w-sm rounded-xl border border-border p-4">
        <div class="flex items-center justify-between gap-4">
          <span class="text-sm font-medium">Delivery details</span>
          <x-ui::collapsible-trigger class="inline-flex h-7 items-center justify-center rounded-lg border border-border px-2.5 text-xs font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Show details</x-ui::collapsible-trigger>
        </div>
        <x-ui::collapsible-content class="pt-3 text-sm text-muted-foreground">
          <p>Standard delivery takes 3-5 business days. Tracking is available after dispatch.</p>
        </x-ui::collapsible-content>
      </x-ui::collapsible>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::collapsible :open="true" class="w-full max-w-sm rounded-xl border border-border p-4">
  <div class="flex items-center justify-between gap-4">
    <span class="text-sm font-medium">Delivery details</span>
    <x-ui::collapsible-trigger class="inline-flex h-7 items-center justify-center rounded-lg border border-border px-2.5 text-xs font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Show details</x-ui::collapsible-trigger>
  </div>
  <x-ui::collapsible-content class="pt-3 text-sm text-muted-foreground">
    <p>Standard delivery takes 3-5 business days. Tracking is available after dispatch.</p>
  </x-ui::collapsible-content>
</x-ui::collapsible>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Disabled trigger and composed content"
    description="Add disabled to Collapsible Trigger when the section cannot be changed. Content can hold other components, such as Badge, Separator or a small list, and the trigger can include icons."
    note="A disabled trigger renders a disabled button and is removed from the tab order by the browser.">
    <x-slot:preview>
      <div class="grid w-full max-w-sm gap-4">
        <x-ui::collapsible class="rounded-xl border border-border p-4">
          <div class="flex items-center justify-between gap-4">
            <span class="text-sm font-medium">Filters</span>
            <x-ui::collapsible-trigger class="inline-flex h-7 items-center gap-1.5 rounded-lg px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">
              <x-ui::icon name="search" class="size-4" />
              <span>More filters</span>
            </x-ui::collapsible-trigger>
          </div>
          <x-ui::collapsible-content class="pt-3">
            <ul class="space-y-2 text-sm text-muted-foreground">
              <li class="flex items-center justify-between gap-2"><span>In stock</span><x-ui::badge variant="secondary">24</x-ui::badge></li>
              <li class="flex items-center justify-between gap-2"><span>On sale</span><x-ui::badge variant="secondary">8</x-ui::badge></li>
            </ul>
          </x-ui::collapsible-content>
        </x-ui::collapsible>
        <x-ui::collapsible class="rounded-xl border border-border p-4">
          <div class="flex items-center justify-between gap-4">
            <span class="text-sm font-medium">Archived orders</span>
            <x-ui::collapsible-trigger disabled class="inline-flex h-7 items-center justify-center rounded-lg px-2.5 text-sm font-medium disabled:pointer-events-none disabled:opacity-50">Unavailable</x-ui::collapsible-trigger>
          </div>
          <x-ui::collapsible-content class="pt-3 text-sm text-muted-foreground">Archive access is disabled for this account.</x-ui::collapsible-content>
        </x-ui::collapsible>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid w-full max-w-sm gap-4">
  <x-ui::collapsible class="rounded-xl border border-border p-4">
    <div class="flex items-center justify-between gap-4">
      <span class="text-sm font-medium">Filters</span>
      <x-ui::collapsible-trigger class="inline-flex h-7 items-center gap-1.5 rounded-lg px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">
        <x-ui::icon name="search" class="size-4" />
        <span>More filters</span>
      </x-ui::collapsible-trigger>
    </div>
    <x-ui::collapsible-content class="pt-3">
      <ul class="space-y-2 text-sm text-muted-foreground">
        <li class="flex items-center justify-between gap-2"><span>In stock</span><x-ui::badge variant="secondary">24</x-ui::badge></li>
        <li class="flex items-center justify-between gap-2"><span>On sale</span><x-ui::badge variant="secondary">8</x-ui::badge></li>
      </ul>
    </x-ui::collapsible-content>
  </x-ui::collapsible>
  <x-ui::collapsible class="rounded-xl border border-border p-4">
    <div class="flex items-center justify-between gap-4">
      <span class="text-sm font-medium">Archived orders</span>
      <x-ui::collapsible-trigger disabled class="inline-flex h-7 items-center justify-center rounded-lg px-2.5 text-sm font-medium disabled:pointer-events-none disabled:opacity-50">Unavailable</x-ui::collapsible-trigger>
    </div>
    <x-ui::collapsible-content class="pt-3 text-sm text-muted-foreground">Archive access is disabled for this account.</x-ui::collapsible-content>
  </x-ui::collapsible>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::collapsible',
    'description' => 'shows or hides a region of content from a custom trigger.',
    'props' => [
      ['open', 'bool', 'false', 'Shows the content on first render. Initial state only.'],
      ['class', 'string', '—', 'Merged with the root classes (the root has no base styles).'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Collapsible Trigger and Collapsible Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::collapsible-trigger</code> — button with prop <code>disabled</code>; gets <code>aria-expanded</code> and <code>data-state=&quot;open|closed&quot;</code>; no base styles, pass your own classes.</li>
        <li><code>x-ui::collapsible-content</code> — content wrapper toggled by <code>x-show</code>; no base styles.</li>
      </ul>
      <p class="mt-2">A11y and keyboard: the trigger is a native button, so Enter and Space toggle the section and focus stays on the trigger. Hidden content stays in the DOM with <code>display: none</code>. The component manages its own state: <code>open</code> sets the initial state only and the library does not provide a change event or an external setter. If you need to react to changes or control the state from outside, use Accordion or compose your own Alpine state. There is no built-in animation; add transition classes to the content if needed.</p>',
  ])
</div>
