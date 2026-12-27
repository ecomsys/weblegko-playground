<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Button Group places related buttons, inputs, selects and text labels in one joined control row.
    The group removes inner borders and rounding, aligns heights and keeps focus rings above the neighbors.
  </p>

  <x-playground.example
    title="Basic group"
    description="Two or more buttons joined into one control. Use it for paired actions such as Back and Next, or for toolbar buttons.">
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-4">
        <x-ui::button-group>
          <x-ui::button variant="outline">Back</x-ui::button>
          <x-ui::button variant="outline">Next</x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group>
          <x-ui::button variant="outline"><x-ui::icon name="arrow-left" /> Back</x-ui::button>
          <x-ui::button variant="outline">Next <x-ui::icon name="arrow-right" /></x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group>
          <x-ui::button><x-ui::icon name="plus" /> New</x-ui::button>
          <x-ui::button variant="outline" size="icon" aria-label="More options"><x-ui::icon name="more-horizontal" /></x-ui::button>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group>
  <x-ui::button variant="outline">Back</x-ui::button>
  <x-ui::button variant="outline">Next</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline"><x-ui::icon name="arrow-left" /> Back</x-ui::button>
  <x-ui::button variant="outline">Next <x-ui::icon name="arrow-right" /></x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button><x-ui::icon name="plus" /> New</x-ui::button>
  <x-ui::button variant="outline" size="icon" aria-label="More options"><x-ui::icon name="more-horizontal" /></x-ui::button>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Sizes"
    description="Mix button sizes in the same group. The group stretches items to the tallest member and keeps the outer corners rounded."
    note="Give all buttons the same height for an even row. A size mismatch is visible as taller and shorter segments.">
    <x-slot:preview>
      <div class="flex flex-wrap items-end gap-4">
        <x-ui::button-group>
          <x-ui::button variant="outline" size="xs">Small</x-ui::button>
          <x-ui::button variant="outline" size="xs">Buttons</x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button variant="outline" size="sm">Small</x-ui::button>
          <x-ui::button variant="outline" size="sm">Buttons</x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button variant="outline">Default</x-ui::button>
          <x-ui::button variant="outline">Buttons</x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button variant="outline" size="lg">Large</x-ui::button>
          <x-ui::button variant="outline" size="lg">Buttons</x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button variant="outline" size="icon-sm" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::button>
          <x-ui::button variant="outline" size="icon-sm" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::button>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group>
  <x-ui::button variant="outline" size="xs">Small</x-ui::button>
  <x-ui::button variant="outline" size="xs">Buttons</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline" size="sm">Small</x-ui::button>
  <x-ui::button variant="outline" size="sm">Buttons</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline">Default</x-ui::button>
  <x-ui::button variant="outline">Buttons</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline" size="lg">Large</x-ui::button>
  <x-ui::button variant="outline" size="lg">Buttons</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline" size="icon-sm" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::button>
  <x-ui::button variant="outline" size="icon-sm" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::button>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Vertical orientation"
    description="Set orientation=&quot;vertical&quot; for a stacked control. The group removes top and bottom borders and rounds the outer corners."
    note="A vertical group keeps its width to fit the content. Use it for zoom controls or compact tool palettes in side panels.">
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-6">
        <x-ui::button-group orientation="vertical">
          <x-ui::button variant="outline">Top</x-ui::button>
          <x-ui::button variant="outline">Middle</x-ui::button>
          <x-ui::button variant="outline">Bottom</x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group orientation="vertical">
          <x-ui::button variant="outline" size="icon" aria-label="Zoom in"><x-ui::icon name="plus" /></x-ui::button>
          <x-ui::button variant="outline" size="icon" aria-label="Zoom out"><x-ui::icon name="minus" /></x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group orientation="vertical">
          <x-ui::button variant="outline" size="sm">Save</x-ui::button>
          <x-ui::button-group-separator orientation="horizontal" />
          <x-ui::button variant="outline" size="sm">Delete</x-ui::button>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group orientation="vertical">
  <x-ui::button variant="outline">Top</x-ui::button>
  <x-ui::button variant="outline">Middle</x-ui::button>
  <x-ui::button variant="outline">Bottom</x-ui::button>
</x-ui::button-group>

<x-ui::button-group orientation="vertical">
  <x-ui::button variant="outline" size="icon" aria-label="Zoom in"><x-ui::icon name="plus" /></x-ui::button>
  <x-ui::button variant="outline" size="icon" aria-label="Zoom out"><x-ui::icon name="minus" /></x-ui::button>
</x-ui::button-group>

<x-ui::button-group orientation="vertical">
  <x-ui::button variant="outline" size="sm">Save</x-ui::button>
  <x-ui::button-group-separator orientation="horizontal" />
  <x-ui::button variant="outline" size="sm">Delete</x-ui::button>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Separator and text"
    description="Add a separator between actions, or a text label that looks like a muted input prefix or suffix."
    note="Use <code>orientation=&quot;vertical&quot;</code> (the default) for a separator inside a horizontal group, and <code>orientation=&quot;horizontal&quot;</code> inside a vertical group.">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-4">
        <x-ui::button-group>
          <x-ui::button variant="outline">Copy</x-ui::button>
          <x-ui::button-group-separator />
          <x-ui::button variant="outline">Paste</x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group>
          <x-ui::button-group-text>https://</x-ui::button-group-text>
          <x-ui::input placeholder="example.com" aria-label="Website address" />
        </x-ui::button-group>

        <x-ui::button-group>
          <x-ui::input placeholder="Search..." aria-label="Search query" />
          <x-ui::button variant="outline"><x-ui::icon name="search" /> Search</x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group>
          <x-ui::button-group-text href="#example"><x-ui::icon name="calendar" /> Docs</x-ui::button-group-text>
          <x-ui::button variant="outline">Open</x-ui::button>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group>
  <x-ui::button variant="outline">Copy</x-ui::button>
  <x-ui::button-group-separator />
  <x-ui::button variant="outline">Paste</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button-group-text>https://</x-ui::button-group-text>
  <x-ui::input placeholder="example.com" aria-label="Website address" />
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::input placeholder="Search..." aria-label="Search query" />
  <x-ui::button variant="outline"><x-ui::icon name="search" /> Search</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button-group-text href="#example"><x-ui::icon name="calendar" /> Docs</x-ui::button-group-text>
  <x-ui::button variant="outline">Open</x-ui::button>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="With Select and nested groups"
    description="Combine a Select trigger with a button, or place one Button Group inside another. Nested groups get a small gap automatically."
    note="The group removes the width of a Select trigger without a width class, so it fits its content. Add <code>class=&quot;w-...&quot;</code> to the trigger to make it wider.">
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-6">
        <x-ui::button-group>
          <x-ui::select name="currency" value="usd" placeholder="Currency">
            <x-ui::select-trigger class="w-32"></x-ui::select-trigger>
            <x-ui::select-content>
              <x-ui::select-item value="usd">USD — US Dollar</x-ui::select-item>
              <x-ui::select-item value="eur">EUR — Euro</x-ui::select-item>
              <x-ui::select-item value="gbp">GBP — Pound Sterling</x-ui::select-item>
            </x-ui::select-content>
          </x-ui::select>
          <x-ui::button variant="outline">Apply</x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group>
          <x-ui::button variant="outline">Undo</x-ui::button>
          <x-ui::button variant="outline">Redo</x-ui::button>
          <x-ui::button-group>
            <x-ui::button variant="outline" size="icon" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::button>
            <x-ui::button variant="outline" size="icon" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::button>
            <x-ui::button variant="outline" size="icon" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::button>
          </x-ui::button-group>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group>
  <x-ui::select name="currency" value="usd" placeholder="Currency">
    <x-ui::select-trigger class="w-32"></x-ui::select-trigger>
    <x-ui::select-content>
      <x-ui::select-item value="usd">USD — US Dollar</x-ui::select-item>
      <x-ui::select-item value="eur">EUR — Euro</x-ui::select-item>
      <x-ui::select-item value="gbp">GBP — Pound Sterling</x-ui::select-item>
    </x-ui::select-content>
  </x-ui::select>
  <x-ui::button variant="outline">Apply</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline">Undo</x-ui::button>
  <x-ui::button variant="outline">Redo</x-ui::button>
  <x-ui::button-group>
    <x-ui::button variant="outline" size="icon" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::button>
    <x-ui::button variant="outline" size="icon" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::button>
    <x-ui::button variant="outline" size="icon" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::button>
  </x-ui::button-group>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Disabled items"
    description="Disable one or all controls inside the group. Disabled buttons keep the joined border and do not receive focus."
    >
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-4">
        <x-ui::button-group>
          <x-ui::button variant="outline">Previous</x-ui::button>
          <x-ui::button variant="outline" disabled>Next</x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button variant="outline" disabled>All</x-ui::button>
          <x-ui::button variant="outline" disabled>Disabled</x-ui::button>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group>
  <x-ui::button variant="outline">Previous</x-ui::button>
  <x-ui::button variant="outline" disabled>Next</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline" disabled>All</x-ui::button>
  <x-ui::button variant="outline" disabled>Disabled</x-ui::button>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::button-group',
    'description' => 'renders a role="group" container and joins its direct children.',
    'props' => [
      ['orientation', 'string', 'horizontal', 'Layout direction: horizontal or vertical. Sets data-orientation.'],
      ['class', 'string', '—', 'Merged with the base classes.'],
      ['role, aria-*, data-*, x-*', 'attributes', '—', 'Passed to the root div.'],
    ],
    'slots' => [
      ['default', 'Buttons, ButtonGroupText, ButtonGroupSeparator, Input, Select or a nested Button Group.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc space-y-1 pl-5">
        <li><code>x-ui::button-group-text</code> — muted label block. Props: <code>href</code>, <code>as</code>; renders an anchor when <code>href</code> or <code>as=&quot;a&quot;</code> is set.</li>
        <li><code>x-ui::button-group-separator</code> — thin divider. Prop: <code>orientation</code> (<code>vertical</code> by default, <code>horizontal</code> for vertical groups).</li>
      </ul>
      <p class="mt-2">Nested Button Groups are supported and get <code>gap-2</code>. The group has no JavaScript; all state comes from its children.</p>',
  ])
</div>
