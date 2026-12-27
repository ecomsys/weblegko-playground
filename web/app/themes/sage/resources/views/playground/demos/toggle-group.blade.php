<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Toggle Group joins several toggles into one control. It works in single and multiple mode, supports horizontal and vertical orientation, inherits <code>variant</code> and <code>size</code> from the group, and supports a joined segmented look with <code>spacing="0"</code>.
  </p>

  <x-playground.example
    title="Single selection"
    description="By default only one item can be active. Clicking the active item again clears the selection. Use it for text alignment or view modes.">
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-6">
        <x-ui::toggle-group type="single" value="center" aria-label="Text alignment">
          <x-ui::toggle-group-item value="left">Left</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="center">Center</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="right">Right</x-ui::toggle-group-item>
        </x-ui::toggle-group>

        <x-ui::toggle-group type="single" variant="outline" size="sm" value="day" aria-label="Period">
          <x-ui::toggle-group-item value="day">Day</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="week">Week</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="month" disabled>Month</x-ui::toggle-group-item>
        </x-ui::toggle-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle-group type="single" value="center" aria-label="Text alignment">
  <x-ui::toggle-group-item value="left">Left</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="center">Center</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="right">Right</x-ui::toggle-group-item>
</x-ui::toggle-group>

<x-ui::toggle-group type="single" variant="outline" size="sm" value="day" aria-label="Period">
  <x-ui::toggle-group-item value="day">Day</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="week">Week</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="month" disabled>Month</x-ui::toggle-group-item>
</x-ui::toggle-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Multiple selection"
    description="Set type=&quot;multiple&quot; to allow several active items. Use it for formatting toolbars and filters."
    note="Items without <code>variant</code> and <code>size</code> inherit them from the group. You can still override both on one item.">
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-4">
        <x-ui::toggle-group type="multiple" variant="outline" aria-label="Formatting">
          <x-ui::toggle-group-item value="bold" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="italic" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="underline" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::toggle-group-item>
        </x-ui::toggle-group>

        <x-ui::toggle-group type="multiple" variant="outline" size="sm" :value="['bold']" aria-label="Quick filters">
          <x-ui::toggle-group-item value="bold" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="italic" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="underline" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::toggle-group-item>
        </x-ui::toggle-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle-group type="multiple" variant="outline" aria-label="Formatting">
  <x-ui::toggle-group-item value="bold" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="italic" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="underline" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::toggle-group-item>
</x-ui::toggle-group>

<x-ui::toggle-group type="multiple" variant="outline" size="sm" :value="['bold']" aria-label="Quick filters">
  <x-ui::toggle-group-item value="bold" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="italic" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="underline" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::toggle-group-item>
</x-ui::toggle-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Sizes and variant inheritance"
    description="Set variant and size once on the group. All items follow the group values, including the outline border and the small height."
    note="Spacing is controlled by the <code>spacing</code> prop (default <code>2</code>, in Tailwind spacing units). The group sets the <code>--gap</code> variable and uses it for the gap.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-4">
        <x-ui::toggle-group variant="outline" size="sm" aria-label="Small outline group">
          <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="c">Month</x-ui::toggle-group-item>
        </x-ui::toggle-group>
        <x-ui::toggle-group variant="outline" aria-label="Default outline group">
          <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="c">Month</x-ui::toggle-group-item>
        </x-ui::toggle-group>
        <x-ui::toggle-group variant="outline" size="lg" aria-label="Large outline group">
          <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
        </x-ui::toggle-group>
        <x-ui::toggle-group variant="outline" :spacing="0" aria-label="Joined group">
          <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="c">Month</x-ui::toggle-group-item>
        </x-ui::toggle-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle-group variant="outline" size="sm" aria-label="Small outline group">
  <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="c">Month</x-ui::toggle-group-item>
</x-ui::toggle-group>

<x-ui::toggle-group variant="outline" aria-label="Default outline group">
  <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="c">Month</x-ui::toggle-group-item>
</x-ui::toggle-group>

<x-ui::toggle-group variant="outline" size="lg" aria-label="Large outline group">
  <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
</x-ui::toggle-group>

<x-ui::toggle-group variant="outline" :spacing="0" aria-label="Joined group">
  <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="c">Month</x-ui::toggle-group-item>
</x-ui::toggle-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Vertical orientation"
    description="Use orientation=&quot;vertical&quot; for stacked controls, for example zoom buttons or compact settings in a side panel. Arrow keys then move focus up and down."
    >
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-6">
        <x-ui::toggle-group orientation="vertical" variant="outline" aria-label="Alignment">
          <x-ui::toggle-group-item value="left" aria-label="Align left"><x-ui::icon name="arrow-left" /></x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="center" aria-label="Align center"><x-ui::icon name="minus" /></x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="right" aria-label="Align right"><x-ui::icon name="arrow-right" /></x-ui::toggle-group-item>
        </x-ui::toggle-group>

        <x-ui::toggle-group orientation="vertical" variant="outline" :spacing="0" aria-label="View mode">
          <x-ui::toggle-group-item value="list">List</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="grid">Grid</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="board" disabled>Board</x-ui::toggle-group-item>
        </x-ui::toggle-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle-group orientation="vertical" variant="outline" aria-label="Alignment">
  <x-ui::toggle-group-item value="left" aria-label="Align left"><x-ui::icon name="arrow-left" /></x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="center" aria-label="Align center"><x-ui::icon name="minus" /></x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="right" aria-label="Align right"><x-ui::icon name="arrow-right" /></x-ui::toggle-group-item>
</x-ui::toggle-group>

<x-ui::toggle-group orientation="vertical" variant="outline" :spacing="0" aria-label="View mode">
  <x-ui::toggle-group-item value="list">List</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="grid">Grid</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="board" disabled>Board</x-ui::toggle-group-item>
</x-ui::toggle-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Keyboard navigation"
    description="Arrow Left and Arrow Right move focus in a horizontal group; Arrow Up and Arrow Down move focus in a vertical group. Home and End jump to the first and last enabled item."
    note="Disabled items are skipped. Focus moves without changing the value — press Space or Enter on the focused item to toggle it.">
    <x-slot:preview>
      <div class="space-y-2">
        <x-ui::toggle-group type="single" variant="outline" value="center" aria-label="Keyboard demo">
          <x-ui::toggle-group-item value="left">Left</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="center">Center</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="right" disabled>Right (disabled)</x-ui::toggle-group-item>
        </x-ui::toggle-group>
        <p class="text-sm text-muted-foreground">Click an item, then use the arrow keys, Home and End.</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle-group type="single" variant="outline" value="center" aria-label="Keyboard demo">
  <x-ui::toggle-group-item value="left">Left</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="center">Center</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="right" disabled>Right (disabled)</x-ui::toggle-group-item>
</x-ui::toggle-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Reaction on change"
    description="The group sends a ui-toggle-group-change event with the current value array. Use it to filter a list, to show the selection or to submit data."
    note="In single mode the value array has zero or one item. In multiple mode it has every active value. The detail also includes the group <code>type</code>.">
    <x-slot:preview>
      <div class="space-y-3" x-data="{ selected: ['bold'], count: 0 }" x-on:ui-toggle-group-change="selected = $event.detail.value; count++">
        <x-ui::toggle-group type="multiple" variant="outline" :value="['bold']" aria-label="Reaction demo">
          <x-ui::toggle-group-item value="bold">Bold</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="italic">Italic</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="underline">Underline</x-ui::toggle-group-item>
        </x-ui::toggle-group>
        <p class="text-sm text-muted-foreground">
          Value: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs" x-text="JSON.stringify(selected)">["bold"]</code>
          <span class="ml-2">Changes: <span class="font-medium text-foreground" x-text="count">0</span></span>
        </p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="space-y-3" x-data="{ selected: ['bold'], count: 0 }" x-on:ui-toggle-group-change="selected = $event.detail.value; count++">
  <x-ui::toggle-group type="multiple" variant="outline" :value="['bold']" aria-label="Reaction demo">
    <x-ui::toggle-group-item value="bold">Bold</x-ui::toggle-group-item>
    <x-ui::toggle-group-item value="italic">Italic</x-ui::toggle-group-item>
    <x-ui::toggle-group-item value="underline">Underline</x-ui::toggle-group-item>
  </x-ui::toggle-group>
  <p class="text-sm text-muted-foreground">
    Value: <code x-text="JSON.stringify(selected)">["bold"]</code>
    <span class="ml-2">Changes: <span class="font-medium text-foreground" x-text="count">0</span></span>
  </p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::toggle-group',
    'description' => 'renders a role="group" container with Alpine state for its items.',
    'props' => [
      ['type', 'string', 'single', 'Selection mode: single or multiple.'],
      ['value', 'string|array|null', 'null', 'Initial selected value (string) or values (array).'],
      ['orientation', 'string', 'horizontal', 'Layout and keyboard axis: horizontal or vertical.'],
      ['variant', 'string', 'default', 'Default item variant: default or outline. Items inherit it unless they set their own.'],
      ['size', 'string', 'default', 'Default item size: sm, default or lg.'],
      ['spacing', 'int', '2', 'Gap between items in Tailwind spacing units. Set 0 for a joined segmented control.'],
    ],
    'events' => [
      ['ui-toggle-group-change', '{ value: string[], type: string }', 'Dispatched when an item changes. Bubbles.'],
    ],
    'slots' => [
      ['default', 'Toggle Group Item components.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponent: x-ui::toggle-group-item</p>
      <ul class="mt-2 list-disc space-y-1 pl-5">
        <li><code>value</code> (string, required) — item value used in the group state and event.</li>
        <li><code>variant</code>, <code>size</code> (string, optional) — override the group value for one item.</li>
        <li><code>disabled</code> (bool) — skip in interaction and keyboard navigation.</li>
        <li><code>type</code> (string, default <code>button</code>) — native button type.</li>
      </ul>
      <p class="mt-2">Items without <code>variant</code> and <code>size</code> inherit them from the group. The group sends <code>aria-label</code> friendly <code>role=&quot;group&quot;</code>; give each group a label when there are several on a page.</p>',
  ])
</div>
