<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Radio Group is a set of native radio inputs that share one name and value. Only one option can be selected, arrow keys move the selection, and the group sends <code>ui-radio-group-change</code> when the value changes. Use <code>orientation</code> to switch between vertical and horizontal layout.
  </p>

  <x-playground.example
    title="Basic group"
    description="Set name and an initial value on the group. Each Radio Group Item has a value and an optional id; connect labels with for. Only one radio in the group is checked at a time."
    >
    <x-slot:preview>
      <x-ui::radio-group name="demo-radio-density" value="comfortable" class="max-w-sm">
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="default" id="demo-radio-default" />
          <x-ui::label for="demo-radio-default">Default</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="comfortable" id="demo-radio-comfortable" />
          <x-ui::label for="demo-radio-comfortable">Comfortable</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="compact" id="demo-radio-compact" />
          <x-ui::label for="demo-radio-compact">Compact</x-ui::label>
        </div>
      </x-ui::radio-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::radio-group name="demo-radio-density" value="comfortable" class="max-w-sm">
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="default" id="demo-radio-default" />
    <x-ui::label for="demo-radio-default">Default</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="comfortable" id="demo-radio-comfortable" />
    <x-ui::label for="demo-radio-comfortable">Comfortable</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="compact" id="demo-radio-compact" />
    <x-ui::label for="demo-radio-compact">Compact</x-ui::label>
  </div>
</x-ui::radio-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="States"
    description="Checked, unchecked, disabled unchecked and disabled checked. The selected circle uses the primary color in light and dark themes, and the inner dot uses the primary foreground color. Tab focus shows the ring."
    >
    <x-slot:preview>
      <div class="grid gap-5">
        <div class="grid gap-2">
          <p class="text-sm font-medium">Checked, unchecked and disabled</p>
          <x-ui::radio-group name="demo-radio-states" value="checked" orientation="horizontal">
            <div class="flex items-center gap-2">
              <x-ui::radio-group-item value="unchecked" id="demo-radio-state-unchecked" />
              <x-ui::label for="demo-radio-state-unchecked">Unchecked</x-ui::label>
            </div>
            <div class="flex items-center gap-2">
              <x-ui::radio-group-item value="checked" id="demo-radio-state-checked" />
              <x-ui::label for="demo-radio-state-checked">Checked</x-ui::label>
            </div>
            <div class="flex items-center gap-2">
              <x-ui::radio-group-item value="disabled" id="demo-radio-state-disabled" disabled />
              <x-ui::label for="demo-radio-state-disabled">Disabled</x-ui::label>
            </div>
          </x-ui::radio-group>
        </div>
        <div class="grid gap-2">
          <p class="text-sm font-medium">Disabled checked</p>
          <x-ui::radio-group name="demo-radio-states-locked" value="locked" orientation="horizontal">
            <div class="flex items-center gap-2">
              <x-ui::radio-group-item value="locked" id="demo-radio-state-locked" disabled />
              <x-ui::label for="demo-radio-state-locked">Locked (selected, disabled)</x-ui::label>
            </div>
            <div class="flex items-center gap-2">
              <x-ui::radio-group-item value="open" id="demo-radio-state-open" />
              <x-ui::label for="demo-radio-state-open">Open</x-ui::label>
            </div>
          </x-ui::radio-group>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-5">
  <div class="grid gap-2">
    <p class="text-sm font-medium">Checked, unchecked and disabled</p>
    <x-ui::radio-group name="demo-radio-states" value="checked" orientation="horizontal">
      <div class="flex items-center gap-2">
        <x-ui::radio-group-item value="unchecked" id="demo-radio-state-unchecked" />
        <x-ui::label for="demo-radio-state-unchecked">Unchecked</x-ui::label>
      </div>
      <div class="flex items-center gap-2">
        <x-ui::radio-group-item value="checked" id="demo-radio-state-checked" />
        <x-ui::label for="demo-radio-state-checked">Checked</x-ui::label>
      </div>
      <div class="flex items-center gap-2">
        <x-ui::radio-group-item value="disabled" id="demo-radio-state-disabled" disabled />
        <x-ui::label for="demo-radio-state-disabled">Disabled</x-ui::label>
      </div>
    </x-ui::radio-group>
  </div>
  <div class="grid gap-2">
    <p class="text-sm font-medium">Disabled checked</p>
    <x-ui::radio-group name="demo-radio-states-locked" value="locked" orientation="horizontal">
      <div class="flex items-center gap-2">
        <x-ui::radio-group-item value="locked" id="demo-radio-state-locked" disabled />
        <x-ui::label for="demo-radio-state-locked">Locked (selected, disabled)</x-ui::label>
      </div>
      <div class="flex items-center gap-2">
        <x-ui::radio-group-item value="open" id="demo-radio-state-open" />
        <x-ui::label for="demo-radio-state-open">Open</x-ui::label>
      </div>
    </x-ui::radio-group>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Horizontal and vertical orientation"
    description="Set orientation to horizontal to get a flex row with wrapping, or leave the default vertical layout (grid). The root gets data-orientation and aria-orientation. For more columns, add grid-cols-* classes to the vertical group."
    >
    <x-slot:preview>
      <div class="grid gap-6">
        <x-ui::radio-group name="demo-radio-layout-row" value="card" orientation="horizontal" class="max-w-lg">
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="list" id="demo-radio-row-list" />
            <x-ui::label for="demo-radio-row-list">List</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="card" id="demo-radio-row-card" />
            <x-ui::label for="demo-radio-row-card">Card</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="table" id="demo-radio-row-table" />
            <x-ui::label for="demo-radio-row-table">Table</x-ui::label>
          </div>
        </x-ui::radio-group>

        <x-ui::radio-group name="demo-radio-layout-grid" value="m" class="grid-cols-2 sm:grid-cols-4">
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="s" id="demo-radio-grid-s" />
            <x-ui::label for="demo-radio-grid-s">Small</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="m" id="demo-radio-grid-m" />
            <x-ui::label for="demo-radio-grid-m">Medium</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="l" id="demo-radio-grid-l" />
            <x-ui::label for="demo-radio-grid-l">Large</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="xl" id="demo-radio-grid-xl" />
            <x-ui::label for="demo-radio-grid-xl">Extra large</x-ui::label>
          </div>
        </x-ui::radio-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::radio-group name="demo-radio-layout-row" value="card" orientation="horizontal" class="max-w-lg">
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="list" id="demo-radio-row-list" />
    <x-ui::label for="demo-radio-row-list">List</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="card" id="demo-radio-row-card" />
    <x-ui::label for="demo-radio-row-card">Card</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="table" id="demo-radio-row-table" />
    <x-ui::label for="demo-radio-row-table">Table</x-ui::label>
  </div>
</x-ui::radio-group>

<x-ui::radio-group name="demo-radio-layout-grid" value="m" class="grid-cols-2 sm:grid-cols-4">
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="s" id="demo-radio-grid-s" />
    <x-ui::label for="demo-radio-grid-s">Small</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="m" id="demo-radio-grid-m" />
    <x-ui::label for="demo-radio-grid-m">Medium</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="l" id="demo-radio-grid-l" />
    <x-ui::label for="demo-radio-grid-l">Large</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="xl" id="demo-radio-grid-xl" />
    <x-ui::label for="demo-radio-grid-xl">Extra large</x-ui::label>
  </div>
</x-ui::radio-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Disabled items"
    description="Set disabled on one item to block it, or disable the whole group with a fieldset and native disabled attributes. Disabled options are skipped by the arrow keys."
    >
    <x-slot:preview>
      <x-ui::radio-group name="demo-radio-plan" value="starter" class="max-w-sm">
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="free" id="demo-radio-free" />
          <x-ui::label for="demo-radio-free">Free</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="starter" id="demo-radio-starter" />
          <x-ui::label for="demo-radio-starter">Starter</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="pro" id="demo-radio-pro" disabled />
          <x-ui::label for="demo-radio-pro">Pro (coming soon)</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="enterprise" id="demo-radio-enterprise" disabled />
          <x-ui::label for="demo-radio-enterprise">Enterprise (contact sales)</x-ui::label>
        </div>
      </x-ui::radio-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::radio-group name="demo-radio-plan" value="starter" class="max-w-sm">
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="free" id="demo-radio-free" />
    <x-ui::label for="demo-radio-free">Free</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="starter" id="demo-radio-starter" />
    <x-ui::label for="demo-radio-starter">Starter</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="pro" id="demo-radio-pro" disabled />
    <x-ui::label for="demo-radio-pro">Pro (coming soon)</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="enterprise" id="demo-radio-enterprise" disabled />
    <x-ui::label for="demo-radio-enterprise">Enterprise (contact sales)</x-ui::label>
  </div>
</x-ui::radio-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="With Field Set and descriptions"
    description="Compose Radio Group with Field Set, Field Legend and horizontal Field rows to add a title and a description to each option. This is the recommended layout for settings pages."
    >
    <x-slot:preview>
      <x-ui::field-set class="max-w-md">
        <x-ui::field-legend variant="label">Workspace visibility</x-ui::field-legend>
        <x-ui::field-group>
          <x-ui::radio-group name="demo-radio-visibility" value="private">
            <x-ui::field orientation="horizontal">
              <x-ui::radio-group-item id="demo-radio-vis-private" value="private" />
              <x-ui::field-content>
                <x-ui::field-label for="demo-radio-vis-private">Private</x-ui::field-label>
                <x-ui::field-description>Only invited members can see the workspace.</x-ui::field-description>
              </x-ui::field-content>
            </x-ui::field>
            <x-ui::field orientation="horizontal">
              <x-ui::radio-group-item id="demo-radio-vis-public" value="public" />
              <x-ui::field-content>
                <x-ui::field-label for="demo-radio-vis-public">Public</x-ui::field-label>
                <x-ui::field-description>Anyone with the link can view the workspace.</x-ui::field-description>
              </x-ui::field-content>
            </x-ui::field>
          </x-ui::radio-group>
        </x-ui::field-group>
      </x-ui::field-set>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field-set class="max-w-md">
  <x-ui::field-legend variant="label">Workspace visibility</x-ui::field-legend>
  <x-ui::field-group>
    <x-ui::radio-group name="demo-radio-visibility" value="private">
      <x-ui::field orientation="horizontal">
        <x-ui::radio-group-item id="demo-radio-vis-private" value="private" />
        <x-ui::field-content>
          <x-ui::field-label for="demo-radio-vis-private">Private</x-ui::field-label>
          <x-ui::field-description>Only invited members can see the workspace.</x-ui::field-description>
        </x-ui::field-content>
      </x-ui::field>
      <x-ui::field orientation="horizontal">
        <x-ui::radio-group-item id="demo-radio-vis-public" value="public" />
        <x-ui::field-content>
          <x-ui::field-label for="demo-radio-vis-public">Public</x-ui::field-label>
          <x-ui::field-description>Anyone with the link can view the workspace.</x-ui::field-description>
        </x-ui::field-content>
      </x-ui::field>
    </x-ui::radio-group>
  </x-ui::field-group>
</x-ui::field-set>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Reaction on change"
    description="Listen to ui-radio-group-change to show the current value or load related fields. The event detail contains the selected value string."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ shipping: 'standard', changes: 0 }" x-on:ui-radio-group-change="shipping = $event.detail.value; changes++">
        <x-ui::radio-group name="demo-radio-shipping" value="standard">
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="standard" id="demo-radio-ship-standard" />
            <x-ui::label for="demo-radio-ship-standard">Standard shipping (3–5 days)</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="express" id="demo-radio-ship-express" />
            <x-ui::label for="demo-radio-ship-express">Express shipping (1–2 days)</x-ui::label>
          </div>
        </x-ui::radio-group>
        <p class="text-sm text-muted-foreground">
          Selected: <span class="font-medium text-foreground" x-text="shipping">standard</span>
          · Changes: <span class="font-medium text-foreground" x-text="changes">0</span>
        </p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ shipping: 'standard', changes: 0 }" x-on:ui-radio-group-change="shipping = $event.detail.value; changes++">
  <x-ui::radio-group name="demo-radio-shipping" value="standard">
    <div class="flex items-center gap-2">
      <x-ui::radio-group-item value="standard" id="demo-radio-ship-standard" />
      <x-ui::label for="demo-radio-ship-standard">Standard shipping (3–5 days)</x-ui::label>
    </div>
    <div class="flex items-center gap-2">
      <x-ui::radio-group-item value="express" id="demo-radio-ship-express" />
      <x-ui::label for="demo-radio-ship-express">Express shipping (1–2 days)</x-ui::label>
    </div>
  </x-ui::radio-group>
  <p class="text-sm text-muted-foreground">
    Selected: <span class="font-medium text-foreground" x-text="shipping">standard</span>
    · Changes: <span class="font-medium text-foreground" x-text="changes">0</span>
  </p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Keyboard navigation"
    description="Native radio inputs handle the keyboard for you: Tab enters the group, Arrow keys move the selection to the previous or next enabled option, and Space selects the focused option. In a horizontal group use Arrow Left/Right; in a vertical group use Arrow Up/Down. Disabled options are skipped."
    >
    <x-slot:preview>
      <x-ui::radio-group name="demo-radio-keys" value="b" class="max-w-sm">
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="a" id="demo-radio-keys-a" />
          <x-ui::label for="demo-radio-keys-a">Option A</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="b" id="demo-radio-keys-b" />
          <x-ui::label for="demo-radio-keys-b">Option B</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="c" id="demo-radio-keys-c" disabled />
          <x-ui::label for="demo-radio-keys-c">Option C (disabled)</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::radio-group-item value="d" id="demo-radio-keys-d" />
          <x-ui::label for="demo-radio-keys-d">Option D</x-ui::label>
        </div>
      </x-ui::radio-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::radio-group name="demo-radio-keys" value="b" class="max-w-sm">
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="a" id="demo-radio-keys-a" />
    <x-ui::label for="demo-radio-keys-a">Option A</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="b" id="demo-radio-keys-b" />
    <x-ui::label for="demo-radio-keys-b">Option B</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="c" id="demo-radio-keys-c" disabled />
    <x-ui::label for="demo-radio-keys-c">Option C (disabled)</x-ui::label>
  </div>
  <div class="flex items-center gap-2">
    <x-ui::radio-group-item value="d" id="demo-radio-keys-d" />
    <x-ui::label for="demo-radio-keys-d">Option D</x-ui::label>
  </div>
</x-ui::radio-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Form submission"
    description="Each option is a native radio input with a shared name, so the checked value is included in FormData without a hidden input. The form below shows the submitted value."
    >
    <x-slot:preview>
      <form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = 'plan: ' + (new FormData($event.target).get('plan') || 'none')">
        <x-ui::radio-group name="plan" value="pro">
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="free" id="demo-radio-form-free" />
            <x-ui::label for="demo-radio-form-free">Free</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="pro" id="demo-radio-form-pro" />
            <x-ui::label for="demo-radio-form-pro">Pro</x-ui::label>
          </div>
          <div class="flex items-center gap-2">
            <x-ui::radio-group-item value="enterprise" id="demo-radio-form-enterprise" />
            <x-ui::label for="demo-radio-form-enterprise">Enterprise</x-ui::label>
          </div>
        </x-ui::radio-group>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = 'plan: ' + (new FormData($event.target).get('plan') || 'none')">
  <x-ui::radio-group name="plan" value="pro">
    <div class="flex items-center gap-2">
      <x-ui::radio-group-item value="free" id="demo-radio-form-free" />
      <x-ui::label for="demo-radio-form-free">Free</x-ui::label>
    </div>
    <div class="flex items-center gap-2">
      <x-ui::radio-group-item value="pro" id="demo-radio-form-pro" />
      <x-ui::label for="demo-radio-form-pro">Pro</x-ui::label>
    </div>
    <div class="flex items-center gap-2">
      <x-ui::radio-group-item value="enterprise" id="demo-radio-form-enterprise" />
      <x-ui::label for="demo-radio-form-enterprise">Enterprise</x-ui::label>
    </div>
  </x-ui::radio-group>
  <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
  <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::radio-group',
    'description' => 'renders a role="radiogroup" container with a shared Alpine value and native radio inputs.',
    'props' => [
      ['name', 'string|null', 'null', 'Shared name attribute of the native radio inputs.'],
      ['value', 'string|null', 'null', 'Initial selected value.'],
      ['orientation', 'string', 'vertical', 'Layout direction: vertical (grid) or horizontal (flex row). Sets data-orientation and aria-orientation.'],
      ['class', 'string', '—', 'Merged with the base classes: grid w-full gap-2 for vertical, flex w-full flex-row flex-wrap items-center gap-2 for horizontal. Add grid-cols-* classes for a multi-column vertical group.'],
    ],
    'events' => [
      ['ui-radio-group-change', '{ value: string }', 'Dispatched when the selected value changes (click, label, keyboard or x-model update). Bubbles.'],
    ],
    'slots' => [
      ['default', 'Radio Group Item elements, usually wrapped in a flex row with a Label.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponent: x-ui::radio-group-item</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>value</code> (string, required) — value sent when this option is selected.</li>
        <li><code>id</code> (string, optional) — id of the native input for <code>label for</code>.</li>
        <li><code>disabled</code> (bool) — blocks this option and skips it in keyboard navigation.</li>
      </ul>
      <p class="mt-2">Each item renders a hidden native radio input with <code>x-model="value"</code>, so native keyboard behavior, single selection per name and form submission work. Checked circles use <code>primary</code> as background and <code>primary-foreground</code> as the inner dot in both light and dark themes. <code>class</code> is applied to the visual circle; other attributes go to the input. There is no separate description prop: use <code>Field</code> with <code>FieldContent</code> for descriptions. The group is uncontrolled: set the initial <code>value</code> and listen to <code>ui-radio-group-change</code> for updates.</p>',
  ])
</div>
