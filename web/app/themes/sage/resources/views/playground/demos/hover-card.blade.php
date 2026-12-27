<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Hover Card shows rich details about a link or a term without a click. It is a non-modal floating panel that opens on hover or focus. The open and close delays prevent flicker when the pointer passes over the trigger.
  </p>

  <x-playground.example
    title="Basic hover card"
    description="Put Hover Card Trigger and Hover Card Content inside Hover Card. Hover the trigger or focus it with Tab to show the card. The trigger renders an anchor when href is set (or when as=&quot;a&quot; is passed), and a button otherwise. An invisible bridge covers the gap, so the pointer can move into the card and use its links without closing it."
    note="The content has role=&quot;dialog&quot;, data-side, data-align and data-state open/closed. Default align is center; this example sets align=&quot;start&quot; so the card stays inside the preview area on small screens.">
    <x-slot:preview>
      <x-ui::hover-card>
        <x-ui::hover-card-trigger href="#example" class="text-sm font-medium underline underline-offset-4">@weblegko</x-ui::hover-card-trigger>
        <x-ui::hover-card-content align="start" class="grid gap-2">
          <div class="flex gap-3">
            <x-ui::avatar>
              <x-ui::avatar-fallback>WL</x-ui::avatar-fallback>
            </x-ui::avatar>
            <div>
              <div class="font-medium">Weblegko UI</div>
              <div class="text-xs text-muted-foreground">@weblegko</div>
            </div>
          </div>
          <p class="text-sm">Blade components for WordPress, Sage and Acorn. Built on shadcn/ui design tokens.</p>
          <div class="flex items-center justify-between gap-2">
            <span class="text-xs text-muted-foreground">Joined January 2026</span>
            <a href="#example" class="text-xs font-medium text-foreground underline underline-offset-4">View profile</a>
          </div>
        </x-ui::hover-card-content>
      </x-ui::hover-card>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::hover-card>
  <x-ui::hover-card-trigger href="#example" class="text-sm font-medium underline underline-offset-4">@weblegko</x-ui::hover-card-trigger>
  <x-ui::hover-card-content align="start" class="grid gap-2">
    <div class="flex gap-3">
      <x-ui::avatar>
        <x-ui::avatar-fallback>WL</x-ui::avatar-fallback>
      </x-ui::avatar>
      <div>
        <div class="font-medium">Weblegko UI</div>
        <div class="text-xs text-muted-foreground">@weblegko</div>
      </div>
    </div>
    <p class="text-sm">Blade components for WordPress, Sage and Acorn. Built on shadcn/ui design tokens.</p>
    <div class="flex items-center justify-between gap-2">
      <span class="text-xs text-muted-foreground">Joined January 2026</span>
      <a href="#example" class="text-xs font-medium text-foreground underline underline-offset-4">View profile</a>
    </div>
  </x-ui::hover-card-content>
</x-ui::hover-card>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Alignment"
    description="Set align to start, center (default) or end on Hover Card Content to choose which edge of the trigger the card follows. For the left and right sides, align controls the vertical position instead: start, center or end."
    >
    <x-slot:preview>
      <div class="grid gap-3">
        <div class="flex justify-start">
          <x-ui::hover-card>
            <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Align start</x-ui::hover-card-trigger>
            <x-ui::hover-card-content align="start">
              <div class="text-sm font-medium">Aligned to start</div>
              <p class="mt-1 text-xs text-muted-foreground">The card is aligned to the left edge of the trigger.</p>
            </x-ui::hover-card-content>
          </x-ui::hover-card>
        </div>
        <div class="flex justify-center">
          <x-ui::hover-card>
            <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Align center</x-ui::hover-card-trigger>
            <x-ui::hover-card-content>
              <div class="text-sm font-medium">Aligned to center</div>
              <p class="mt-1 text-xs text-muted-foreground">This is the default: the card is centered on the trigger.</p>
            </x-ui::hover-card-content>
          </x-ui::hover-card>
        </div>
        <div class="flex justify-end">
          <x-ui::hover-card>
            <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Align end</x-ui::hover-card-trigger>
            <x-ui::hover-card-content align="end">
              <div class="text-sm font-medium">Aligned to end</div>
              <p class="mt-1 text-xs text-muted-foreground">The card is aligned to the right edge of the trigger.</p>
            </x-ui::hover-card-content>
          </x-ui::hover-card>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-3">
  <div class="flex justify-start">
    <x-ui::hover-card>
      <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Align start</x-ui::hover-card-trigger>
      <x-ui::hover-card-content align="start">
        <div class="text-sm font-medium">Aligned to start</div>
        <p class="mt-1 text-xs text-muted-foreground">The card is aligned to the left edge of the trigger.</p>
      </x-ui::hover-card-content>
    </x-ui::hover-card>
  </div>
  <div class="flex justify-center">
    <x-ui::hover-card>
      <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Align center</x-ui::hover-card-trigger>
      <x-ui::hover-card-content>
        <div class="text-sm font-medium">Aligned to center</div>
        <p class="mt-1 text-xs text-muted-foreground">This is the default: the card is centered on the trigger.</p>
      </x-ui::hover-card-content>
    </x-ui::hover-card>
  </div>
  <div class="flex justify-end">
    <x-ui::hover-card>
      <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Align end</x-ui::hover-card-trigger>
      <x-ui::hover-card-content align="end">
        <div class="text-sm font-medium">Aligned to end</div>
        <p class="mt-1 text-xs text-muted-foreground">The card is aligned to the right edge of the trigger.</p>
      </x-ui::hover-card-content>
    </x-ui::hover-card>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Opens above the trigger"
    description="Set side to top to place the card above the trigger. The side prop also accepts bottom (default), left and right; for left and right, align controls the vertical position. Give the preview container enough space above the trigger so the card is not clipped."
    >
    <x-slot:preview>
      <div class="pt-28">
        <x-ui::hover-card>
          <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Open above</x-ui::hover-card-trigger>
          <x-ui::hover-card-content side="top" align="start">
            <div class="text-sm font-medium">Opens above</div>
            <p class="mt-1 text-xs text-muted-foreground">This card is placed above the trigger with the side prop.</p>
          </x-ui::hover-card-content>
        </x-ui::hover-card>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="pt-28">
  <x-ui::hover-card>
    <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Open above</x-ui::hover-card-trigger>
    <x-ui::hover-card-content side="top" align="start">
      <div class="text-sm font-medium">Opens above</div>
      <p class="mt-1 text-xs text-muted-foreground">This card is placed above the trigger with the side prop.</p>
    </x-ui::hover-card-content>
  </x-ui::hover-card>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Open and close delays"
    description="Set open-delay and close-delay in milliseconds on Hover Card. The defaults are 700 ms before opening and 300 ms before closing. Focus always opens the card immediately, and Escape closes it immediately."
    >
    <x-slot:preview>
      <div class="grid gap-3">
        <x-ui::hover-card>
          <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Default delays: 700 / 300 ms</x-ui::hover-card-trigger>
          <x-ui::hover-card-content align="start">
            <div class="text-sm font-medium">Default delays</div>
            <p class="mt-1 text-xs text-muted-foreground">Opens after 700 ms and closes 300 ms after the pointer leaves.</p>
          </x-ui::hover-card-content>
        </x-ui::hover-card>
        <x-ui::hover-card :open-delay="100" :close-delay="100">
          <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Fast delays: 100 / 100 ms</x-ui::hover-card-trigger>
          <x-ui::hover-card-content align="start">
            <div class="text-sm font-medium">Fast delays</div>
            <p class="mt-1 text-xs text-muted-foreground">Opens after 100 ms and closes 100 ms after the pointer leaves.</p>
          </x-ui::hover-card-content>
        </x-ui::hover-card>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-3">
  <x-ui::hover-card>
    <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Default delays: 700 / 300 ms</x-ui::hover-card-trigger>
    <x-ui::hover-card-content align="start">
      <div class="text-sm font-medium">Default delays</div>
      <p class="mt-1 text-xs text-muted-foreground">Opens after 700 ms and closes 300 ms after the pointer leaves.</p>
    </x-ui::hover-card-content>
  </x-ui::hover-card>
  <x-ui::hover-card :open-delay="100" :close-delay="100">
    <x-ui::hover-card-trigger class="text-sm font-medium underline underline-offset-4">Fast delays: 100 / 100 ms</x-ui::hover-card-trigger>
    <x-ui::hover-card-content align="start">
      <div class="text-sm font-medium">Fast delays</div>
      <p class="mt-1 text-xs text-muted-foreground">Opens after 100 ms and closes 100 ms after the pointer leaves.</p>
    </x-ui::hover-card-content>
  </x-ui::hover-card>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::hover-card',
    'description' => 'renders a rich preview panel that opens on hover or focus.',
    'props' => [
      ['open', 'bool', 'false', 'Initial open state.'],
      ['openDelay', 'int', '700', 'Delay in milliseconds before the card opens on hover.'],
      ['closeDelay', 'int', '300', 'Delay in milliseconds before the card closes after the pointer leaves.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Hover Card Trigger and Hover Card Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::hover-card-trigger</code> — opens the card on hover or focus; props <code>href</code> and <code>as</code>. Renders an <code>&lt;a&gt;</code> when <code>href</code> is set or <code>as=&quot;a&quot;</code>, and <code>&lt;button type=&quot;button&quot;&gt;</code> otherwise.</li>
        <li><code>x-ui::hover-card-content</code> — floating panel; props <code>side</code> (<code>bottom</code> default, <code>top</code>, <code>left</code>, <code>right</code>) and <code>align</code> (<code>center</code> default, <code>start</code>, <code>end</code>).</li>
      </ul>
      <p class="mt-2">Behavior: pointer enter opens the card after <code>openDelay</code>; pointer leave closes it after <code>closeDelay</code>. Focus opens the card immediately, focus leaving the trigger and content closes it immediately, and Escape closes it immediately. The content has <code>role=&quot;dialog&quot;</code>, <code>data-side</code>, <code>data-align</code> and <code>data-state</code> (<code>open</code> or <code>closed</code>). It is not teleported: it is absolutely positioned inside a <code>relative inline-block</code> wrapper, so a parent with <code>overflow: hidden</code> can clip it. Use <code>show()</code>, <code>hide()</code>, <code>showNow()</code> or <code>hideNow()</code> in Alpine expressions to control it. Multiple cards on one page keep separate state.</p>',
  ])
</div>
