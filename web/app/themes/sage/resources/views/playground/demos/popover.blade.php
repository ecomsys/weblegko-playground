<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Popover is a non-modal floating panel anchored to a trigger. It opens on trigger click and closes on a click outside or on Escape. Unlike Dialog, it does not lock the page scroll and does not trap focus, so the rest of the page stays usable while it is open.
  </p>

  <x-playground.example
    title="Basic popover"
    description="Put Popover Trigger and Popover Content inside Popover. The content is placed in a relative wrapper next to the trigger, so keep it inside a container with enough space. Click the trigger to toggle the panel, click outside or press Escape to close it."
    note="The trigger has aria-haspopup=&quot;dialog&quot; and aria-expanded; the content has role=&quot;dialog&quot;, data-side, data-align and data-state open/closed. On Escape focus returns to the trigger.">
    <x-slot:preview>
      <x-ui::popover>
        <x-ui::popover-trigger>Open popover</x-ui::popover-trigger>
        <x-ui::popover-content>
          <x-ui::popover-header>
            <x-ui::popover-title>Dimensions</x-ui::popover-title>
            <x-ui::popover-description>Set the dimensions for the layer.</x-ui::popover-description>
          </x-ui::popover-header>
          <div class="grid gap-3">
            <div class="grid gap-1.5">
              <x-ui::label for="demo-popover-width">Width</x-ui::label>
              <x-ui::input id="demo-popover-width" value="100%" />
            </div>
            <div class="grid gap-1.5">
              <x-ui::label for="demo-popover-height">Height</x-ui::label>
              <x-ui::input id="demo-popover-height" value="25px" />
            </div>
          </div>
          <x-ui::button size="sm" x-on:click="hide()">Save dimensions</x-ui::button>
        </x-ui::popover-content>
      </x-ui::popover>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::popover>
  <x-ui::popover-trigger>Open popover</x-ui::popover-trigger>
  <x-ui::popover-content>
    <x-ui::popover-header>
      <x-ui::popover-title>Dimensions</x-ui::popover-title>
      <x-ui::popover-description>Set the dimensions for the layer.</x-ui::popover-description>
    </x-ui::popover-header>
    <div class="grid gap-3">
      <div class="grid gap-1.5">
        <x-ui::label for="demo-popover-width">Width</x-ui::label>
        <x-ui::input id="demo-popover-width" value="100%" />
      </div>
      <div class="grid gap-1.5">
        <x-ui::label for="demo-popover-height">Height</x-ui::label>
        <x-ui::input id="demo-popover-height" value="25px" />
      </div>
    </div>
    <x-ui::button size="sm" x-on:click="hide()">Save dimensions</x-ui::button>
  </x-ui::popover-content>
</x-ui::popover>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Alignment"
    description="Set align to start (default), center or end on Popover Content to choose which edge of the trigger the panel follows. For the left and right sides, align controls the vertical position instead: start, center or end."
    >
    <x-slot:preview>
      <div class="grid gap-3">
        <div class="flex justify-start">
          <x-ui::popover>
            <x-ui::popover-trigger>Align start</x-ui::popover-trigger>
            <x-ui::popover-content align="start">
              <x-ui::popover-title>Aligned to start</x-ui::popover-title>
              <x-ui::popover-description>The panel is aligned to the left edge of the trigger.</x-ui::popover-description>
            </x-ui::popover-content>
          </x-ui::popover>
        </div>
        <div class="flex justify-center">
          <x-ui::popover>
            <x-ui::popover-trigger>Align center</x-ui::popover-trigger>
            <x-ui::popover-content align="center">
              <x-ui::popover-title>Aligned to center</x-ui::popover-title>
              <x-ui::popover-description>The panel is centered on the trigger.</x-ui::popover-description>
            </x-ui::popover-content>
          </x-ui::popover>
        </div>
        <div class="flex justify-end">
          <x-ui::popover>
            <x-ui::popover-trigger>Align end</x-ui::popover-trigger>
            <x-ui::popover-content align="end">
              <x-ui::popover-title>Aligned to end</x-ui::popover-title>
              <x-ui::popover-description>The panel is aligned to the right edge of the trigger.</x-ui::popover-description>
            </x-ui::popover-content>
          </x-ui::popover>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-3">
  <div class="flex justify-start">
    <x-ui::popover>
      <x-ui::popover-trigger>Align start</x-ui::popover-trigger>
      <x-ui::popover-content align="start">
        <x-ui::popover-title>Aligned to start</x-ui::popover-title>
        <x-ui::popover-description>The panel is aligned to the left edge of the trigger.</x-ui::popover-description>
      </x-ui::popover-content>
    </x-ui::popover>
  </div>
  <div class="flex justify-center">
    <x-ui::popover>
      <x-ui::popover-trigger>Align center</x-ui::popover-trigger>
      <x-ui::popover-content align="center">
        <x-ui::popover-title>Aligned to center</x-ui::popover-title>
        <x-ui::popover-description>The panel is centered on the trigger.</x-ui::popover-description>
      </x-ui::popover-content>
    </x-ui::popover>
  </div>
  <div class="flex justify-end">
    <x-ui::popover>
      <x-ui::popover-trigger>Align end</x-ui::popover-trigger>
      <x-ui::popover-content align="end">
        <x-ui::popover-title>Aligned to end</x-ui::popover-title>
        <x-ui::popover-description>The panel is aligned to the right edge of the trigger.</x-ui::popover-description>
      </x-ui::popover-content>
    </x-ui::popover>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Opens above the trigger"
    description="Set side to top to place the panel above the trigger. The side prop also accepts bottom (default), left and right; for left and right, align controls the vertical position. Give the preview container enough space above the trigger so the panel is not clipped."
    >
    <x-slot:preview>
      <div class="pt-32">
        <x-ui::popover>
          <x-ui::popover-trigger>Open above</x-ui::popover-trigger>
          <x-ui::popover-content side="top">
            <x-ui::popover-title>Opens above</x-ui::popover-title>
            <x-ui::popover-description>This panel is placed above the trigger with the side prop.</x-ui::popover-description>
          </x-ui::popover-content>
        </x-ui::popover>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="pt-32">
  <x-ui::popover>
    <x-ui::popover-trigger>Open above</x-ui::popover-trigger>
    <x-ui::popover-content side="top">
      <x-ui::popover-title>Opens above</x-ui::popover-title>
      <x-ui::popover-description>This panel is placed above the trigger with the side prop.</x-ui::popover-description>
    </x-ui::popover-content>
  </x-ui::popover>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Disabled trigger"
    description="Set disabled on Popover Trigger to block opening. The trigger gets the disabled attribute and cannot toggle the panel."
    >
    <x-slot:preview>
      <x-ui::popover>
        <x-ui::popover-trigger disabled>Disabled trigger</x-ui::popover-trigger>
        <x-ui::popover-content>
          <x-ui::popover-title>Disabled</x-ui::popover-title>
          <x-ui::popover-description>The disabled trigger cannot open this popover.</x-ui::popover-description>
        </x-ui::popover-content>
      </x-ui::popover>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::popover>
  <x-ui::popover-trigger disabled>Disabled trigger</x-ui::popover-trigger>
  <x-ui::popover-content>
    <x-ui::popover-title>Disabled</x-ui::popover-title>
    <x-ui::popover-description>The disabled trigger cannot open this popover.</x-ui::popover-description>
  </x-ui::popover-content>
</x-ui::popover>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::popover',
    'description' => 'renders a non-modal floating panel anchored to its trigger.',
    'props' => [
      ['open', 'bool', 'false', 'Initial open state.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Popover Trigger and Popover Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::popover-trigger</code> — button that toggles the panel; prop <code>disabled</code>; gets <code>aria-haspopup=&quot;dialog&quot;</code> and <code>aria-expanded</code>.</li>
        <li><code>x-ui::popover-content</code> — anchored panel; props <code>side</code> (<code>bottom</code> default, <code>top</code>, <code>left</code>, <code>right</code>) and <code>align</code> (<code>start</code> default, <code>center</code>, <code>end</code>). Add width classes to change the default <code>w-72</code>.</li>
        <li><code>x-ui::popover-header</code>, <code>x-ui::popover-title</code>, <code>x-ui::popover-description</code> — layout parts.</li>
      </ul>
      <p class="mt-2">Behavior: the trigger calls <code>toggle()</code>; a click outside the popover closes it; Escape closes it and returns focus to the trigger. The panel has <code>role=&quot;dialog&quot;</code>, <code>data-side</code>, <code>data-align</code> and <code>data-state</code> (<code>open</code> or <code>closed</code>). The content is not teleported: it is absolutely positioned inside a <code>relative inline-block</code> wrapper, so a parent with <code>overflow: hidden</code> can clip it. Use <code>show()</code>, <code>hide()</code> or <code>toggle()</code> in Alpine expressions to control it. Multiple popovers on one page keep separate state.</p>',
  ])
</div>
