<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Tooltip shows a short hint on hover or keyboard focus. It is not modal: the content ignores pointer events, so it never blocks clicks. Use it for labels, icons and keyboard shortcuts, not for forms or buttons.
  </p>

  <x-playground.example
    title="Basic tooltip"
    description="Put Tooltip Trigger and Tooltip Content inside Tooltip. Hover the trigger or focus it with Tab to show the hint. Leave the trigger or move focus away to hide it. Press Escape while the trigger is focused to hide it too."
    note="The content has role=&quot;tooltip&quot;, data-side and data-state open/closed. The default side is top. The content has pointer-events-none. The content is portaled to the shared portal root and positioned with fixed coordinates.">
    <x-slot:preview>
      <div class="pt-10">
        <x-ui::tooltip>
          <x-ui::tooltip-trigger>Hover or focus me</x-ui::tooltip-trigger>
          <x-ui::tooltip-content>This is a tooltip</x-ui::tooltip-content>
        </x-ui::tooltip>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::tooltip>
  <x-ui::tooltip-trigger>Hover or focus me</x-ui::tooltip-trigger>
  <x-ui::tooltip-content>This is a tooltip</x-ui::tooltip-content>
</x-ui::tooltip>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Tooltip with arrow"
    description="Set arrow on Tooltip Content to show a small pointer between the tooltip and its trigger. The arrow follows the resolved side, including after automatic flipping near the viewport edge."
    note="arrow defaults to false. The arrow color matches the tooltip background and is a visual continuation of the bubble.">
    <x-slot:preview>
      <div class="pt-10">
        <x-ui::tooltip>
          <x-ui::tooltip-trigger>Hover or focus me</x-ui::tooltip-trigger>
          <x-ui::tooltip-content arrow>Tooltip with an arrow</x-ui::tooltip-content>
        </x-ui::tooltip>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::tooltip>
  <x-ui::tooltip-trigger>Hover or focus me</x-ui::tooltip-trigger>
  <x-ui::tooltip-content arrow>Tooltip with an arrow</x-ui::tooltip-content>
</x-ui::tooltip>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Four directions"
    description="Set side to top (default), bottom, left or right on Tooltip Content. Top and bottom place the tooltip centered above or below the trigger; left and right place it centered beside the trigger. The arrow follows the side."
    >
    <x-slot:preview>
      <div class="grid gap-9 pt-10">
        <div class="flex justify-start">
          <x-ui::tooltip>
            <x-ui::tooltip-trigger>Top</x-ui::tooltip-trigger>
            <x-ui::tooltip-content side="top" arrow>Tooltip on top</x-ui::tooltip-content>
          </x-ui::tooltip>
        </div>
        <div class="flex justify-start">
          <x-ui::tooltip>
            <x-ui::tooltip-trigger>Bottom</x-ui::tooltip-trigger>
            <x-ui::tooltip-content side="bottom" arrow>Tooltip on bottom</x-ui::tooltip-content>
          </x-ui::tooltip>
        </div>
        <div class="flex justify-start">
          <x-ui::tooltip>
            <x-ui::tooltip-trigger>Right</x-ui::tooltip-trigger>
            <x-ui::tooltip-content side="right" arrow>Tooltip on right</x-ui::tooltip-content>
          </x-ui::tooltip>
        </div>
        <div class="flex justify-end">
          <x-ui::tooltip>
            <x-ui::tooltip-trigger>Left</x-ui::tooltip-trigger>
            <x-ui::tooltip-content side="left" arrow>Tooltip on left</x-ui::tooltip-content>
          </x-ui::tooltip>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::tooltip>
  <x-ui::tooltip-trigger>Top</x-ui::tooltip-trigger>
  <x-ui::tooltip-content side="top" arrow>Tooltip on top</x-ui::tooltip-content>
</x-ui::tooltip>

<x-ui::tooltip>
  <x-ui::tooltip-trigger>Bottom</x-ui::tooltip-trigger>
  <x-ui::tooltip-content side="bottom" arrow>Tooltip on bottom</x-ui::tooltip-content>
</x-ui::tooltip>

<x-ui::tooltip>
  <x-ui::tooltip-trigger>Right</x-ui::tooltip-trigger>
  <x-ui::tooltip-content side="right" arrow>Tooltip on right</x-ui::tooltip-content>
</x-ui::tooltip>

<x-ui::tooltip>
  <x-ui::tooltip-trigger>Left</x-ui::tooltip-trigger>
  <x-ui::tooltip-content side="left" arrow>Tooltip on left</x-ui::tooltip-content>
</x-ui::tooltip>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Offset"
    description="Set offset on Tooltip Content to change the distance between the trigger and the tooltip tip in pixels. Hover or focus the trigger to open the tooltip, then click it to cycle offset 0 → 4 → 8 → 12 → 16."
    note="offset defaults to 6. Works with and without arrow. With an arrow the distance is measured to the arrow tip; without an arrow it is measured to the bubble edge.">
    <x-slot:preview>
      <div class="grid justify-items-center gap-4 pt-12" x-data="{
        offset: 8,
        cycle() {
          const values = [0, 4, 8, 12, 16];
          this.offset = values[(values.indexOf(this.offset) + 1) % values.length];
          window.dispatchEvent(new CustomEvent('ui-tooltip-refresh'));
        }
      }">
        <x-ui::tooltip>
          <x-ui::tooltip-trigger x-on:click="cycle()">Offset: <span x-text="offset">8</span> px</x-ui::tooltip-trigger>
          <x-ui::tooltip-content arrow x-bind:data-offset="offset">offset: <span x-text="offset">8</span> px</x-ui::tooltip-content>
        </x-ui::tooltip>
        <p class="text-xs text-muted-foreground">Click the trigger to cycle offset 0 → 4 → 8 → 12 → 16.</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid justify-items-center gap-4 pt-12" x-data="{
  offset: 8,
  cycle() {
    const values = [0, 4, 8, 12, 16];
    this.offset = values[(values.indexOf(this.offset) + 1) % values.length];
    window.dispatchEvent(new CustomEvent('ui-tooltip-refresh'));
  }
}">
  <x-ui::tooltip>
    <x-ui::tooltip-trigger x-on:click="cycle()">Offset: <span x-text="offset">8</span> px</x-ui::tooltip-trigger>
    <x-ui::tooltip-content arrow x-bind:data-offset="offset">offset: <span x-text="offset">8</span> px</x-ui::tooltip-content>
  </x-ui::tooltip>
  <p class="text-xs text-muted-foreground">Click the trigger to cycle offset 0 → 4 → 8 → 12 → 16.</p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::tooltip',
    'description' => 'renders a short hint on hover or keyboard focus.',
    'props' => [
      ['open', 'bool', 'false', 'Root Tooltip: initial open state.'],
      ['side', 'string', 'top', 'Tooltip Content: preferred placement. One of top, bottom, left, right.'],
      ['align', 'string', 'center', 'Tooltip Content: alignment along the cross axis. One of center, start, end.'],
      ['offset', 'int', '6', 'Tooltip Content: distance in pixels between the trigger and the tooltip tip.'],
      ['arrow', 'bool', 'false', 'Tooltip Content: show a small arrow that points at the trigger.'],
      ['class', 'string', '—', 'Any component: Tailwind utilities merged through Tailwind Merge.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element of the component.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Tooltip Trigger and Tooltip Content.'],
    ],
    'notes' => '<p>Markup: root <code>div</code> with <code>data-slot=&quot;tooltip&quot;</code> and <code>x-data=&quot;uiTooltip({open})&quot;</code>. Trigger is a <code>button</code> with <code>data-slot=&quot;tooltip-trigger&quot;</code>. Content is a portaled <code>div</code> with <code>role=&quot;tooltip&quot;</code>, <code>data-slot=&quot;tooltip-content&quot;</code>, <code>data-side</code>, <code>data-align</code>, <code>data-offset</code> and <code>data-state</code>.</p>
      <p class="mt-2">Behavior: the trigger calls <code>show()</code> on <code>mouseenter</code> and <code>focus</code>, and <code>hide()</code> on <code>mouseleave</code> and <code>blur</code>. Escape hides the tooltip while the trigger is focused. The content has <code>pointer-events-none</code> and is positioned with fixed coordinates that follow the trigger on scroll and resize. It closes when the trigger leaves the viewport. Multiple tooltips keep separate state.</p>
      <p class="mt-2">Placement: <code>side</code> is the preferred side. Floating UI flips it when there is not enough room near the viewport edge and clamps the bubble inside the viewport. <code>align</code> sets start, center or end alignment. <code>offset</code> is measured in pixels along the resolved side and works with and without <code>arrow</code>. With an arrow the offset is measured to the arrow tip; the arrow stays attached to the bubble.</p>
      <p class="mt-2">Accessibility: triggers are focusable buttons; add <code>aria-label</code> for icon-only triggers. The content is marked <code>role=&quot;tooltip&quot;</code>. Inside Tooltip Content, <code>x-ui::kbd</code> switches to light text on the dark bubble.</p>',
  ])
</div>
