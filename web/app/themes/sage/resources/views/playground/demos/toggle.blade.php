<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Toggle is a two-state button for formatting options and view switches. It keeps its pressed state in Alpine, exposes it through <code>aria-pressed</code> and <code>data-state</code>, and sends a <code>ui-toggle-change</code> event on every change.
  </p>

  <x-playground.example
    title="Variants and sizes"
    description="Two variants (default and outline) and three sizes (sm, default and lg). Use default for toolbars and outline when the toggle sits on a white or card background.">
    <x-slot:preview>
      <div class="flex flex-col gap-4">
        <div class="flex flex-wrap items-center gap-2">
          <x-ui::toggle pressed aria-label="Toggle bold"><x-ui::icon name="bold" /></x-ui::toggle>
          <x-ui::toggle aria-label="Toggle italic"><x-ui::icon name="italic" /></x-ui::toggle>
          <x-ui::toggle variant="outline" aria-label="Toggle underline"><x-ui::icon name="underline" /></x-ui::toggle>
          <x-ui::toggle variant="outline">Outline</x-ui::toggle>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <x-ui::toggle size="sm">Small</x-ui::toggle>
          <x-ui::toggle>Default</x-ui::toggle>
          <x-ui::toggle size="lg">Large</x-ui::toggle>
          <x-ui::toggle size="sm" variant="outline" pressed>Small outline</x-ui::toggle>
          <x-ui::toggle size="lg" variant="outline">Large outline</x-ui::toggle>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle pressed aria-label="Toggle bold"><x-ui::icon name="bold" /></x-ui::toggle>
<x-ui::toggle aria-label="Toggle italic"><x-ui::icon name="italic" /></x-ui::toggle>
<x-ui::toggle variant="outline" aria-label="Toggle underline"><x-ui::icon name="underline" /></x-ui::toggle>
<x-ui::toggle variant="outline">Outline</x-ui::toggle>

<x-ui::toggle size="sm">Small</x-ui::toggle>
<x-ui::toggle>Default</x-ui::toggle>
<x-ui::toggle size="lg">Large</x-ui::toggle>
<x-ui::toggle size="sm" variant="outline" pressed>Small outline</x-ui::toggle>
<x-ui::toggle size="lg" variant="outline">Large outline</x-ui::toggle>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Pressed and disabled states"
    description="Use the pressed prop for the initial state. A disabled toggle does not change and does not receive focus."
    note="<code>pressed</code> is only the initial value. After Alpine starts, the component manages the state itself and reports changes through the event.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::toggle pressed>Pressed initially</x-ui::toggle>
        <x-ui::toggle>Not pressed</x-ui::toggle>
        <x-ui::toggle variant="outline" pressed>Outline pressed</x-ui::toggle>
        <x-ui::toggle disabled>Disabled</x-ui::toggle>
        <x-ui::toggle variant="outline" pressed disabled>Disabled pressed</x-ui::toggle>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle pressed>Pressed initially</x-ui::toggle>
<x-ui::toggle>Not pressed</x-ui::toggle>
<x-ui::toggle variant="outline" pressed>Outline pressed</x-ui::toggle>
<x-ui::toggle disabled>Disabled</x-ui::toggle>
<x-ui::toggle variant="outline" pressed disabled>Disabled pressed</x-ui::toggle>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Reaction on change"
    description="Listen to the ui-toggle-change event to keep your own state in sync, show a counter or send a request. The event detail contains the pressed boolean."
    note="The event bubbles from the toggle. Use <code>x-on:ui-toggle-change=&quot;...&quot;</code> on any wrapper element.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-3" x-data="{ active: false, changes: 0 }" x-on:ui-toggle-change="active = $event.detail.pressed; changes++">
        <x-ui::toggle variant="outline" :pressed="false" aria-label="Show notifications">
          <x-ui::icon name="bell" />
          <span x-text="active ? 'Notifications on' : 'Notifications off'">Notifications off</span>
        </x-ui::toggle>
        <span class="text-sm text-muted-foreground">Changes: <span class="font-medium text-foreground" x-text="changes">0</span></span>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center gap-3" x-data="{ active: false, changes: 0 }" x-on:ui-toggle-change="active = $event.detail.pressed; changes++">
  <x-ui::toggle variant="outline" :pressed="false" aria-label="Show notifications">
    <x-ui::icon name="bell" />
    <span x-text="active ? 'Notifications on' : 'Notifications off'">Notifications off</span>
  </x-ui::toggle>
  <span class="text-sm text-muted-foreground">Changes: <span class="font-medium text-foreground" x-text="changes">0</span></span>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Toolbar composition"
    description="Place several toggles in an accessible toolbar. Each toggle keeps its own pressed state and the toolbar groups them for screen readers."
    note="Set <code>role=&quot;toolbar&quot;</code> and <code>aria-label</code> on the wrapper. Icon-only toggles need their own <code>aria-label</code>.">
    <x-slot:preview>
      <div role="toolbar" aria-label="Text formatting" class="flex w-fit items-center gap-1 rounded-lg border border-border p-1">
        <x-ui::toggle size="sm" variant="outline" pressed aria-label="Bold"><x-ui::icon name="bold" /></x-ui::toggle>
        <x-ui::toggle size="sm" variant="outline" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::toggle>
        <x-ui::toggle size="sm" variant="outline" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::toggle>
        <div class="mx-1 h-5 w-px bg-border" aria-hidden="true"></div>
        <x-ui::toggle size="sm" variant="outline" pressed aria-label="Align left"><x-ui::icon name="arrow-left" /></x-ui::toggle>
        <x-ui::toggle size="sm" variant="outline" aria-label="Align right"><x-ui::icon name="arrow-right" /></x-ui::toggle>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div role="toolbar" aria-label="Text formatting" class="flex w-fit items-center gap-1 rounded-lg border border-border p-1">
  <x-ui::toggle size="sm" variant="outline" pressed aria-label="Bold"><x-ui::icon name="bold" /></x-ui::toggle>
  <x-ui::toggle size="sm" variant="outline" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::toggle>
  <x-ui::toggle size="sm" variant="outline" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::toggle>
  <div class="mx-1 h-5 w-px bg-border" aria-hidden="true"></div>
  <x-ui::toggle size="sm" variant="outline" pressed aria-label="Align left"><x-ui::icon name="arrow-left" /></x-ui::toggle>
  <x-ui::toggle size="sm" variant="outline" aria-label="Align right"><x-ui::icon name="arrow-right" /></x-ui::toggle>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Custom classes and form values"
    description="Pass any classes to change the look. Toggle renders a button with type=&quot;button&quot;, so it does not submit a form. To submit its state, mirror it into a hidden input."
    note="Bind a hidden input with <code>x-bind:value</code> and listen to the event. This keeps the form slim and the toggle accessible.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-4">
        <x-ui::toggle class="rounded-full px-4 data-[state=on]:bg-primary data-[state=on]:text-primary-foreground">Custom pill</x-ui::toggle>
        <form x-data="{ pinned: false }" x-on:ui-toggle-change="pinned = $event.detail.pressed" class="flex items-center gap-2">
          <input type="hidden" name="pinned" :value="pinned ? '1' : '0'" value="0" />
          <x-ui::toggle variant="outline">Pin to top</x-ui::toggle>
          <span class="text-sm text-muted-foreground">hidden input: <code x-text="pinned ? '1' : '0'">0</code></span>
        </form>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle class="rounded-full px-4 data-[state=on]:bg-primary data-[state=on]:text-primary-foreground">Custom pill</x-ui::toggle>

<form x-data="{ pinned: false }" x-on:ui-toggle-change="pinned = $event.detail.pressed" class="flex items-center gap-2">
  <input type="hidden" name="pinned" :value="pinned ? '1' : '0'" value="0" />
  <x-ui::toggle variant="outline">Pin to top</x-ui::toggle>
  <span class="text-sm text-muted-foreground">hidden input: <code x-text="pinned ? '1' : '0'">0</code></span>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::toggle',
    'description' => 'renders a button with aria-pressed and data-state managed by Alpine.',
    'props' => [
      ['variant', 'string', 'default', 'Visual variant: default or outline.'],
      ['size', 'string', 'default', 'Size: sm, default or lg.'],
      ['pressed', 'bool', 'false', 'Initial pressed state. After init, the state is managed by Alpine.'],
      ['disabled', 'bool', 'false', 'Disables the button.'],
      ['type', 'string', 'button', 'Native button type.'],
    ],
    'events' => [
      ['ui-toggle-change', '{ pressed: boolean }', 'Dispatched on every state change. Bubbles.'],
    ],
    'slots' => [
      ['default', 'Label, icon or both.'],
    ],
    'notes' => 'Other attributes (<code>class</code>, <code>aria-label</code>, <code>data-*</code>, <code>x-on:*</code>) are passed to the button. <code>aria-pressed</code> and <code>data-state</code> (<code>on</code> / <code>off</code>) update automatically. There is no <code>asChild</code>.',
  ])
</div>
