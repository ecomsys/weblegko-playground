<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Combobox combines a text input with a filterable listbox. The user can type to filter, pick an item with the mouse or keyboard, and clear the value. The selected value goes to a hidden input for forms.
  </p>

  <x-playground.example
    title="Basic combobox"
    description="Put Combobox Input and Combobox Content inside Combobox. Typing filters the items; Arrow Up/Down move the active item, Enter selects it and Escape closes the list. A disabled item stays visible but cannot be chosen."
    note="The input has <code>role=&quot;combobox&quot;</code>, <code>aria-expanded</code> and <code>aria-autocomplete=&quot;list&quot;</code>; items have <code>role=&quot;option&quot;</code> and <code>aria-selected</code>. The empty message shows when no item matches the query.">
    <x-slot:preview>
      <x-ui::combobox name="fruit" placeholder="Select a fruit" class="w-72">
        <x-ui::combobox-input />
        <x-ui::combobox-content>
          <x-ui::combobox-empty>No fruits found.</x-ui::combobox-empty>
          <x-ui::combobox-list>
            <x-ui::combobox-item value="apple">Apple</x-ui::combobox-item>
            <x-ui::combobox-item value="banana">Banana</x-ui::combobox-item>
            <x-ui::combobox-item value="blueberry">Blueberry</x-ui::combobox-item>
            <x-ui::combobox-item value="grapes" disabled>Grapes (disabled)</x-ui::combobox-item>
            <x-ui::combobox-item value="pineapple">Pineapple</x-ui::combobox-item>
          </x-ui::combobox-list>
        </x-ui::combobox-content>
      </x-ui::combobox>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::combobox name="fruit" placeholder="Select a fruit" class="w-72">
  <x-ui::combobox-input />
  <x-ui::combobox-content>
    <x-ui::combobox-empty>No fruits found.</x-ui::combobox-empty>
    <x-ui::combobox-list>
      <x-ui::combobox-item value="apple">Apple</x-ui::combobox-item>
      <x-ui::combobox-item value="banana">Banana</x-ui::combobox-item>
      <x-ui::combobox-item value="blueberry">Blueberry</x-ui::combobox-item>
      <x-ui::combobox-item value="grapes" disabled>Grapes (disabled)</x-ui::combobox-item>
      <x-ui::combobox-item value="pineapple">Pineapple</x-ui::combobox-item>
    </x-ui::combobox-list>
  </x-ui::combobox-content>
</x-ui::combobox>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Initial value, clear button and trigger"
    description="Set value to show an initial item. Combobox Input has showClear to add a clear button and showTrigger (on by default) to add the chevron button. When a value is selected, the clear button replaces the chevron; clearing shows the list again."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-5">
        <x-ui::combobox name="fruit-clear" value="banana" placeholder="Select a fruit" class="w-full">
          <x-ui::combobox-input :show-clear="true" />
          <x-ui::combobox-content>
            <x-ui::combobox-empty>No fruits found.</x-ui::combobox-empty>
            <x-ui::combobox-list>
              <x-ui::combobox-item value="apple">Apple</x-ui::combobox-item>
              <x-ui::combobox-item value="banana">Banana</x-ui::combobox-item>
              <x-ui::combobox-item value="blueberry">Blueberry</x-ui::combobox-item>
              <x-ui::combobox-item value="pineapple">Pineapple</x-ui::combobox-item>
            </x-ui::combobox-list>
          </x-ui::combobox-content>
        </x-ui::combobox>

        <x-ui::combobox name="fruit-no-trigger" placeholder="No chevron (show-trigger false)" class="w-full">
          <x-ui::combobox-input :show-trigger="false" />
          <x-ui::combobox-content>
            <x-ui::combobox-list>
              <x-ui::combobox-item value="apple">Apple</x-ui::combobox-item>
              <x-ui::combobox-item value="banana">Banana</x-ui::combobox-item>
            </x-ui::combobox-list>
          </x-ui::combobox-content>
        </x-ui::combobox>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::combobox name="fruit-clear" value="banana" placeholder="Select a fruit" class="w-full">
  <x-ui::combobox-input :show-clear="true" />
  <x-ui::combobox-content>
    <x-ui::combobox-empty>No fruits found.</x-ui::combobox-empty>
    <x-ui::combobox-list>
      <x-ui::combobox-item value="apple">Apple</x-ui::combobox-item>
      <x-ui::combobox-item value="banana">Banana</x-ui::combobox-item>
      <x-ui::combobox-item value="blueberry">Blueberry</x-ui::combobox-item>
      <x-ui::combobox-item value="pineapple">Pineapple</x-ui::combobox-item>
    </x-ui::combobox-list>
  </x-ui::combobox-content>
</x-ui::combobox>

<x-ui::combobox name="fruit-no-trigger" placeholder="No chevron (show-trigger false)" class="w-full">
  <x-ui::combobox-input :show-trigger="false" />
  <x-ui::combobox-content>
    <x-ui::combobox-list>
      <x-ui::combobox-item value="apple">Apple</x-ui::combobox-item>
      <x-ui::combobox-item value="banana">Banana</x-ui::combobox-item>
    </x-ui::combobox-list>
  </x-ui::combobox-content>
</x-ui::combobox>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Groups, labels and separators"
    description="Wrap items in Combobox Group with a Combobox Label. Groups hide automatically when none of their items match the query. Use Combobox Separator between groups."
    >
    <x-slot:preview>
      <x-ui::combobox name="timezone" placeholder="Select timezone" class="w-80">
        <x-ui::combobox-input />
        <x-ui::combobox-content>
          <x-ui::combobox-empty>No timezone found.</x-ui::combobox-empty>
          <x-ui::combobox-list>
            <x-ui::combobox-group>
              <x-ui::combobox-label>North America</x-ui::combobox-label>
              <x-ui::combobox-item value="est">Eastern Standard Time (EST)</x-ui::combobox-item>
              <x-ui::combobox-item value="cst">Central Standard Time (CST)</x-ui::combobox-item>
              <x-ui::combobox-item value="pst">Pacific Standard Time (PST)</x-ui::combobox-item>
            </x-ui::combobox-group>
            <x-ui::combobox-separator />
            <x-ui::combobox-group>
              <x-ui::combobox-label>Europe</x-ui::combobox-label>
              <x-ui::combobox-item value="gmt">Greenwich Mean Time (GMT)</x-ui::combobox-item>
              <x-ui::combobox-item value="cet">Central European Time (CET)</x-ui::combobox-item>
            </x-ui::combobox-group>
          </x-ui::combobox-list>
        </x-ui::combobox-content>
      </x-ui::combobox>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::combobox name="timezone" placeholder="Select timezone" class="w-80">
  <x-ui::combobox-input />
  <x-ui::combobox-content>
    <x-ui::combobox-empty>No timezone found.</x-ui::combobox-empty>
    <x-ui::combobox-list>
      <x-ui::combobox-group>
        <x-ui::combobox-label>North America</x-ui::combobox-label>
        <x-ui::combobox-item value="est">Eastern Standard Time (EST)</x-ui::combobox-item>
        <x-ui::combobox-item value="cst">Central Standard Time (CST)</x-ui::combobox-item>
        <x-ui::combobox-item value="pst">Pacific Standard Time (PST)</x-ui::combobox-item>
      </x-ui::combobox-group>
      <x-ui::combobox-separator />
      <x-ui::combobox-group>
        <x-ui::combobox-label>Europe</x-ui::combobox-label>
        <x-ui::combobox-item value="gmt">Greenwich Mean Time (GMT)</x-ui::combobox-item>
        <x-ui::combobox-item value="cet">Central European Time (CET)</x-ui::combobox-item>
      </x-ui::combobox-group>
    </x-ui::combobox-list>
  </x-ui::combobox-content>
</x-ui::combobox>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Disabled combobox"
    description="Set disabled on Combobox to block typing, opening and clearing. The input and buttons show the disabled state and the list stays closed."
    >
    <x-slot:preview>
      <x-ui::combobox name="disabled-fruit" value="apple" placeholder="Select a fruit" disabled class="w-72">
        <x-ui::combobox-input :show-clear="true" />
        <x-ui::combobox-content>
          <x-ui::combobox-list>
            <x-ui::combobox-item value="apple">Apple</x-ui::combobox-item>
            <x-ui::combobox-item value="banana">Banana</x-ui::combobox-item>
          </x-ui::combobox-list>
        </x-ui::combobox-content>
      </x-ui::combobox>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::combobox name="disabled-fruit" value="apple" placeholder="Select a fruit" disabled class="w-72">
  <x-ui::combobox-input :show-clear="true" />
  <x-ui::combobox-content>
    <x-ui::combobox-list>
      <x-ui::combobox-item value="apple">Apple</x-ui::combobox-item>
      <x-ui::combobox-item value="banana">Banana</x-ui::combobox-item>
    </x-ui::combobox-list>
  </x-ui::combobox-content>
</x-ui::combobox>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Reaction on change and programmatic change"
    description="Listen to ui-combobox-change to read value and label. The buttons call setValue on the Combobox root; setValue updates the input, the check marks and the hidden input without opening the list."
    note="To change the value from code, find the Combobox root and call <code>Alpine.$data(root).setValue('blueberry')</code>, or dispatch a <code>ui-combobox-set</code> event with <code>detail.value</code> on the root.">
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ picked: '', changes: 0 }" x-on:ui-combobox-change="picked = $event.detail.value || '(empty)'; changes++">
        <div x-ref="fruitWrap">
          <x-ui::combobox name="fruit-reactive" placeholder="Select a fruit" class="w-full">
            <x-ui::combobox-input :show-clear="true" />
            <x-ui::combobox-content>
              <x-ui::combobox-list>
                <x-ui::combobox-item value="apple">Apple</x-ui::combobox-item>
                <x-ui::combobox-item value="banana">Banana</x-ui::combobox-item>
                <x-ui::combobox-item value="blueberry">Blueberry</x-ui::combobox-item>
              </x-ui::combobox-list>
            </x-ui::combobox-content>
          </x-ui::combobox>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.fruitWrap.querySelector('[data-slot=combobox]')).setValue('apple')">Set apple</x-ui::button>
          <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.fruitWrap.querySelector('[data-slot=combobox]')).setValue('blueberry')">Set blueberry</x-ui::button>
        </div>
        <p class="text-sm text-muted-foreground">Picked: <span class="font-medium text-foreground" x-text="picked || '—'">—</span> · Changes: <span class="font-medium text-foreground" x-text="changes">0</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ picked: '', changes: 0 }" x-on:ui-combobox-change="picked = $event.detail.value || '(empty)'; changes++">
  <div x-ref="fruitWrap">
    <x-ui::combobox name="fruit-reactive" placeholder="Select a fruit" class="w-full">
      <x-ui::combobox-input :show-clear="true" />
      <x-ui::combobox-content>
        <x-ui::combobox-list>
          <x-ui::combobox-item value="apple">Apple</x-ui::combobox-item>
          <x-ui::combobox-item value="banana">Banana</x-ui::combobox-item>
          <x-ui::combobox-item value="blueberry">Blueberry</x-ui::combobox-item>
        </x-ui::combobox-list>
      </x-ui::combobox-content>
    </x-ui::combobox>
  </div>
  <div class="flex flex-wrap items-center gap-2">
    <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.fruitWrap.querySelector('[data-slot=combobox]')).setValue('apple')">Set apple</x-ui::button>
    <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.fruitWrap.querySelector('[data-slot=combobox]')).setValue('blueberry')">Set blueberry</x-ui::button>
  </div>
  <p class="text-sm text-muted-foreground">Picked: <span class="font-medium text-foreground" x-text="picked || '—'">—</span> · Changes: <span class="font-medium text-foreground" x-text="changes">0</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Form submission"
    description="When name is set, Combobox renders a hidden input with the selected value. The form below shows what FormData contains after each change."
    >
    <x-slot:preview>
      <form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::field>
          <x-ui::field-label for="demo-combobox-fruit">Favorite fruit</x-ui::field-label>
          <x-ui::combobox name="fruit" placeholder="Select a fruit" class="w-full">
            <x-ui::combobox-input id="demo-combobox-fruit" />
            <x-ui::combobox-content>
              <x-ui::combobox-list>
                <x-ui::combobox-item value="apple">Apple</x-ui::combobox-item>
                <x-ui::combobox-item value="banana">Banana</x-ui::combobox-item>
                <x-ui::combobox-item value="blueberry">Blueberry</x-ui::combobox-item>
              </x-ui::combobox-list>
            </x-ui::combobox-content>
          </x-ui::combobox>
        </x-ui::field>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::field>
    <x-ui::field-label for="demo-combobox-fruit">Favorite fruit</x-ui::field-label>
    <x-ui::combobox name="fruit" placeholder="Select a fruit" class="w-full">
      <x-ui::combobox-input />
      <x-ui::combobox-content>
        <x-ui::combobox-list>
          <x-ui::combobox-item value="apple">Apple</x-ui::combobox-item>
          <x-ui::combobox-item value="banana">Banana</x-ui::combobox-item>
          <x-ui::combobox-item value="blueberry">Blueberry</x-ui::combobox-item>
        </x-ui::combobox-list>
      </x-ui::combobox-content>
    </x-ui::combobox>
  </x-ui::field>
  <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
  <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::combobox',
    'description' => 'renders a filterable combobox with an input, a listbox popup and a hidden form input.',
    'props' => [
      ['name', 'string|null', 'null', 'Form field name for the hidden input.'],
      ['value', 'string|null', 'null', 'Initial selected value. The label is taken from the matching item.'],
      ['placeholder', 'string', 'Select...', 'Input placeholder.'],
      ['disabled', 'bool', 'false', 'Disables typing, opening and clearing.'],
    ],
    'events' => [
      ['ui-combobox-change', '{ value: string, label: string }', 'Dispatched when the user selects or clears an item. Bubbles.'],
    ],
    'slots' => [
      ['default', 'Combobox Input and Combobox Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::combobox-input</code> — input with wrapper; props <code>showTrigger</code> (default true) and <code>showClear</code> (default false). The wrapper takes focus-visible ring classes.</li>
        <li><code>x-ui::combobox-content</code> — popup panel, shown when open.</li>
        <li><code>x-ui::combobox-list</code> — scrollable listbox (<code>role=&quot;listbox&quot;</code>).</li>
        <li><code>x-ui::combobox-item</code> — option; props <code>value</code> (required), <code>disabled</code>. Shows a check icon when selected.</li>
        <li><code>x-ui::combobox-group</code>, <code>x-ui::combobox-label</code>, <code>x-ui::combobox-separator</code> — grouping; groups hide when no item matches.</li>
        <li><code>x-ui::combobox-empty</code> — empty message, shown when no item is visible; default text &quot;No items found.&quot;.</li>
      </ul>
      <p class="mt-2">Keyboard: type to filter, Arrow Up/Down to move, Home/End, Enter to select, Escape to close, Tab to close. Programmatic change: <code>Alpine.$data(root).setValue(value)</code> or the <code>ui-combobox-set</code> event with <code>detail.value</code>. The list shows all items again when the input text matches the selected label.</p>',
  ])
</div>
