<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Select is a custom listbox with a trigger, a menu, groups and keyboard support. It keeps the selected value and label in Alpine, sends <code>ui-select-change</code> and adds a hidden input for forms.
  </p>

  <x-playground.example
    title="Basic select"
    description="Put Select Trigger and Select Content inside Select. The trigger shows the placeholder until the user picks an item. Arrow keys, Enter, Space, Home, End, Escape and letter type-ahead work inside the menu."
    >
    <x-slot:preview>
      <x-ui::select name="fruit" placeholder="Select a fruit">
        <x-ui::select-trigger class="w-56"></x-ui::select-trigger>
        <x-ui::select-content>
          <x-ui::select-item value="apple">Apple</x-ui::select-item>
          <x-ui::select-item value="banana">Banana</x-ui::select-item>
          <x-ui::select-item value="blueberry">Blueberry</x-ui::select-item>
          <x-ui::select-item value="grapes">Grapes</x-ui::select-item>
          <x-ui::select-item value="pineapple">Pineapple</x-ui::select-item>
        </x-ui::select-content>
      </x-ui::select>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::select name="fruit" placeholder="Select a fruit">
  <x-ui::select-trigger class="w-56"></x-ui::select-trigger>
  <x-ui::select-content>
    <x-ui::select-item value="apple">Apple</x-ui::select-item>
    <x-ui::select-item value="banana">Banana</x-ui::select-item>
    <x-ui::select-item value="blueberry">Blueberry</x-ui::select-item>
    <x-ui::select-item value="grapes">Grapes</x-ui::select-item>
    <x-ui::select-item value="pineapple">Pineapple</x-ui::select-item>
  </x-ui::select-content>
</x-ui::select>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Groups, labels and separators"
    description="Wrap options in Select Group with a Select Label. Use Select Separator between groups or sections. Set disabled on an option to keep it visible but not selectable."
    note="The trigger content in this example is the built-in value span that the component renders. With a value and no label prop, the label is taken from the matching option after Alpine starts.">
    <x-slot:preview>
      <x-ui::select name="timezone" value="est" placeholder="Select timezone">
        <x-ui::select-trigger class="w-64"></x-ui::select-trigger>
        <x-ui::select-content>
          <x-ui::select-group>
            <x-ui::select-label>North America</x-ui::select-label>
            <x-ui::select-item value="est">Eastern Standard Time (EST)</x-ui::select-item>
            <x-ui::select-item value="cst">Central Standard Time (CST)</x-ui::select-item>
            <x-ui::select-item value="pst">Pacific Standard Time (PST)</x-ui::select-item>
          </x-ui::select-group>
          <x-ui::select-separator />
          <x-ui::select-group>
            <x-ui::select-label>Europe</x-ui::select-label>
            <x-ui::select-item value="gmt">Greenwich Mean Time (GMT)</x-ui::select-item>
            <x-ui::select-item value="cet">Central European Time (CET)</x-ui::select-item>
            <x-ui::select-item value="msk" disabled>Moscow Time (disabled)</x-ui::select-item>
          </x-ui::select-group>
        </x-ui::select-content>
      </x-ui::select>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::select name="timezone" value="est" placeholder="Select timezone">
  <x-ui::select-trigger class="w-64"></x-ui::select-trigger>
  <x-ui::select-content>
    <x-ui::select-group>
      <x-ui::select-label>North America</x-ui::select-label>
      <x-ui::select-item value="est">Eastern Standard Time (EST)</x-ui::select-item>
      <x-ui::select-item value="cst">Central Standard Time (CST)</x-ui::select-item>
      <x-ui::select-item value="pst">Pacific Standard Time (PST)</x-ui::select-item>
    </x-ui::select-group>
    <x-ui::select-separator />
    <x-ui::select-group>
      <x-ui::select-label>Europe</x-ui::select-label>
      <x-ui::select-item value="gmt">Greenwich Mean Time (GMT)</x-ui::select-item>
      <x-ui::select-item value="cet">Central European Time (CET)</x-ui::select-item>
      <x-ui::select-item value="msk" disabled>Moscow Time (disabled)</x-ui::select-item>
    </x-ui::select-group>
  </x-ui::select-content>
</x-ui::select>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Sizes and widths"
    description="Select Trigger has two sizes: default (h-8) and sm (h-7). Set the width with a Tailwind class on the trigger or on the Select root."
    >
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-4">
        <x-ui::select name="size-default" value="apple" placeholder="Default size">
          <x-ui::select-trigger class="w-44"></x-ui::select-trigger>
          <x-ui::select-content>
            <x-ui::select-item value="apple">Apple</x-ui::select-item>
            <x-ui::select-item value="banana">Banana</x-ui::select-item>
          </x-ui::select-content>
        </x-ui::select>
        <x-ui::select name="size-sm" value="banana" placeholder="Small size">
          <x-ui::select-trigger size="sm" class="w-40"></x-ui::select-trigger>
          <x-ui::select-content>
            <x-ui::select-item value="apple">Apple</x-ui::select-item>
            <x-ui::select-item value="banana">Banana</x-ui::select-item>
          </x-ui::select-content>
        </x-ui::select>
        <x-ui::select name="size-wide" value="usd" placeholder="Currency">
          <x-ui::select-trigger class="w-72"></x-ui::select-trigger>
          <x-ui::select-content>
            <x-ui::select-item value="usd">United States Dollar (USD)</x-ui::select-item>
            <x-ui::select-item value="eur">Euro (EUR)</x-ui::select-item>
          </x-ui::select-content>
        </x-ui::select>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::select name="size-default" value="apple" placeholder="Default size">
  <x-ui::select-trigger class="w-44"></x-ui::select-trigger>
  <x-ui::select-content>
    <x-ui::select-item value="apple">Apple</x-ui::select-item>
    <x-ui::select-item value="banana">Banana</x-ui::select-item>
  </x-ui::select-content>
</x-ui::select>

<x-ui::select name="size-sm" value="banana" placeholder="Small size">
  <x-ui::select-trigger size="sm" class="w-40"></x-ui::select-trigger>
  <x-ui::select-content>
    <x-ui::select-item value="apple">Apple</x-ui::select-item>
    <x-ui::select-item value="banana">Banana</x-ui::select-item>
  </x-ui::select-content>
</x-ui::select>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Disabled, invalid and Field"
    description="Set disabled on Select to block the trigger. Wrap the select in Field with invalid to show a label, a description and an error; set aria-invalid=&quot;true&quot; on the trigger to get the destructive border and ring."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-5">
        <x-ui::field>
          <x-ui::field-label for="demo-select-role">Role</x-ui::field-label>
          <x-ui::select name="role" value="editor" placeholder="Select role">
            <x-ui::select-trigger id="demo-select-role" class="w-full"></x-ui::select-trigger>
            <x-ui::select-content>
              <x-ui::select-item value="viewer">Viewer</x-ui::select-item>
              <x-ui::select-item value="editor">Editor</x-ui::select-item>
              <x-ui::select-item value="admin">Admin</x-ui::select-item>
            </x-ui::select-content>
          </x-ui::select>
          <x-ui::field-description>Editors can change content but not billing.</x-ui::field-description>
        </x-ui::field>

        <x-ui::field invalid>
          <x-ui::field-label for="demo-select-invalid">Plan</x-ui::field-label>
          <x-ui::select placeholder="Select a plan">
            <x-ui::select-trigger id="demo-select-invalid" class="w-full" aria-invalid="true"></x-ui::select-trigger>
            <x-ui::select-content>
              <x-ui::select-item value="starter">Starter</x-ui::select-item>
              <x-ui::select-item value="pro">Pro</x-ui::select-item>
            </x-ui::select-content>
          </x-ui::select>
          <x-ui::field-error :errors="['Choose a plan to continue.']" />
        </x-ui::field>

        <x-ui::select placeholder="Disabled" disabled>
          <x-ui::select-trigger class="w-full"></x-ui::select-trigger>
          <x-ui::select-content>
            <x-ui::select-item value="one">One</x-ui::select-item>
          </x-ui::select-content>
        </x-ui::select>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field>
  <x-ui::field-label for="demo-select-role">Role</x-ui::field-label>
  <x-ui::select name="role" value="editor" placeholder="Select role">
    <x-ui::select-trigger id="demo-select-role" class="w-full"></x-ui::select-trigger>
    <x-ui::select-content>
      <x-ui::select-item value="viewer">Viewer</x-ui::select-item>
      <x-ui::select-item value="editor">Editor</x-ui::select-item>
      <x-ui::select-item value="admin">Admin</x-ui::select-item>
    </x-ui::select-content>
  </x-ui::select>
  <x-ui::field-description>Editors can change content but not billing.</x-ui::field-description>
</x-ui::field>

<x-ui::field invalid>
  <x-ui::field-label for="demo-select-invalid">Plan</x-ui::field-label>
  <x-ui::select placeholder="Select a plan">
    <x-ui::select-trigger id="demo-select-invalid" class="w-full" aria-invalid="true"></x-ui::select-trigger>
    <x-ui::select-content>
      <x-ui::select-item value="starter">Starter</x-ui::select-item>
      <x-ui::select-item value="pro">Pro</x-ui::select-item>
    </x-ui::select-content>
  </x-ui::select>
  <x-ui::field-error :errors="['Choose a plan to continue.']" />
</x-ui::field>

<x-ui::select placeholder="Disabled" disabled>
  <x-ui::select-trigger class="w-full"></x-ui::select-trigger>
  <x-ui::select-content>
    <x-ui::select-item value="one">One</x-ui::select-item>
  </x-ui::select-content>
</x-ui::select>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Reaction on change and programmatic change"
    description="Listen to ui-select-change to update your own state. The buttons set the value with setValue, which updates the trigger and the hidden input without opening the menu."
    note="To change the value from code, find the Select root and call <code>Alpine.$data(root).setValue('archived')</code>, or dispatch a <code>ui-select-set</code> event with <code>detail.value</code> on the root.">
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ status: 'active', changes: 0 }" x-on:ui-select-change="status = $event.detail.value; changes++">
        <div x-ref="statusWrap">
          <x-ui::select name="status" value="active" placeholder="Status">
            <x-ui::select-trigger class="w-full"></x-ui::select-trigger>
            <x-ui::select-content>
              <x-ui::select-item value="active">Active</x-ui::select-item>
              <x-ui::select-item value="paused">Paused</x-ui::select-item>
              <x-ui::select-item value="archived">Archived</x-ui::select-item>
            </x-ui::select-content>
          </x-ui::select>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.statusWrap.querySelector('[data-slot=select]')).setValue('paused')">Set paused</x-ui::button>
          <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.statusWrap.querySelector('[data-slot=select]')).setValue('archived')">Set archived</x-ui::button>
        </div>
        <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="status">active</span> · Changes: <span class="font-medium text-foreground" x-text="changes">0</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ status: 'active', changes: 0 }" x-on:ui-select-change="status = $event.detail.value; changes++">
  <div x-ref="statusWrap">
    <x-ui::select name="status" value="active" placeholder="Status">
      <x-ui::select-trigger class="w-full"></x-ui::select-trigger>
      <x-ui::select-content>
        <x-ui::select-item value="active">Active</x-ui::select-item>
        <x-ui::select-item value="paused">Paused</x-ui::select-item>
        <x-ui::select-item value="archived">Archived</x-ui::select-item>
      </x-ui::select-content>
    </x-ui::select>
  </div>
  <div class="flex flex-wrap items-center gap-2">
    <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.statusWrap.querySelector('[data-slot=select]')).setValue('paused')">Set paused</x-ui::button>
    <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.statusWrap.querySelector('[data-slot=select]')).setValue('archived')">Set archived</x-ui::button>
  </div>
  <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="status">active</span> · Changes: <span class="font-medium text-foreground" x-text="changes">0</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Long list"
    description="The menu has a maximum height of 16rem and scrolls when the list is long. Keep long lists grouped so users can scan them faster."
    >
    <x-slot:preview>
      <x-ui::select name="country" value="de" placeholder="Select a country">
        <x-ui::select-trigger class="w-64"></x-ui::select-trigger>
        <x-ui::select-content>
          <x-ui::select-item value="at">Austria</x-ui::select-item>
          <x-ui::select-item value="be">Belgium</x-ui::select-item>
          <x-ui::select-item value="br">Brazil</x-ui::select-item>
          <x-ui::select-item value="ca">Canada</x-ui::select-item>
          <x-ui::select-item value="cn">China</x-ui::select-item>
          <x-ui::select-item value="de">Germany</x-ui::select-item>
          <x-ui::select-item value="dk">Denmark</x-ui::select-item>
          <x-ui::select-item value="es">Spain</x-ui::select-item>
          <x-ui::select-item value="fi">Finland</x-ui::select-item>
          <x-ui::select-item value="fr">France</x-ui::select-item>
          <x-ui::select-item value="gb">United Kingdom</x-ui::select-item>
          <x-ui::select-item value="in">India</x-ui::select-item>
          <x-ui::select-item value="it">Italy</x-ui::select-item>
          <x-ui::select-item value="jp">Japan</x-ui::select-item>
          <x-ui::select-item value="mx">Mexico</x-ui::select-item>
          <x-ui::select-item value="nl">Netherlands</x-ui::select-item>
          <x-ui::select-item value="no">Norway</x-ui::select-item>
          <x-ui::select-item value="pl">Poland</x-ui::select-item>
          <x-ui::select-item value="pt">Portugal</x-ui::select-item>
          <x-ui::select-item value="se">Sweden</x-ui::select-item>
          <x-ui::select-item value="us">United States</x-ui::select-item>
        </x-ui::select-content>
      </x-ui::select>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::select name="country" value="de" placeholder="Select a country">
  <x-ui::select-trigger class="w-64"></x-ui::select-trigger>
  <x-ui::select-content>
    <x-ui::select-item value="at">Austria</x-ui::select-item>
    <x-ui::select-item value="be">Belgium</x-ui::select-item>
    <x-ui::select-item value="br">Brazil</x-ui::select-item>
    <x-ui::select-item value="ca">Canada</x-ui::select-item>
    <x-ui::select-item value="cn">China</x-ui::select-item>
    <x-ui::select-item value="de">Germany</x-ui::select-item>
    <x-ui::select-item value="dk">Denmark</x-ui::select-item>
    <x-ui::select-item value="es">Spain</x-ui::select-item>
    <x-ui::select-item value="fi">Finland</x-ui::select-item>
    <x-ui::select-item value="fr">France</x-ui::select-item>
    <x-ui::select-item value="gb">United Kingdom</x-ui::select-item>
    <x-ui::select-item value="in">India</x-ui::select-item>
    <x-ui::select-item value="it">Italy</x-ui::select-item>
    <x-ui::select-item value="jp">Japan</x-ui::select-item>
    <x-ui::select-item value="mx">Mexico</x-ui::select-item>
    <x-ui::select-item value="nl">Netherlands</x-ui::select-item>
    <x-ui::select-item value="no">Norway</x-ui::select-item>
    <x-ui::select-item value="pl">Poland</x-ui::select-item>
    <x-ui::select-item value="pt">Portugal</x-ui::select-item>
    <x-ui::select-item value="se">Sweden</x-ui::select-item>
    <x-ui::select-item value="us">United States</x-ui::select-item>
  </x-ui::select-content>
</x-ui::select>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Form submission"
    description="When name is set, Select renders a hidden input with the current value. The form below submits the value and shows what FormData contains after each change."
    >
    <x-slot:preview>
      <form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::select name="role" value="editor" placeholder="Select role">
          <x-ui::select-trigger class="w-full"></x-ui::select-trigger>
          <x-ui::select-content>
            <x-ui::select-item value="viewer">Viewer</x-ui::select-item>
            <x-ui::select-item value="editor">Editor</x-ui::select-item>
            <x-ui::select-item value="admin">Admin</x-ui::select-item>
          </x-ui::select-content>
        </x-ui::select>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::select name="role" value="editor" placeholder="Select role">
    <x-ui::select-trigger class="w-full"></x-ui::select-trigger>
    <x-ui::select-content>
      <x-ui::select-item value="viewer">Viewer</x-ui::select-item>
      <x-ui::select-item value="editor">Editor</x-ui::select-item>
      <x-ui::select-item value="admin">Admin</x-ui::select-item>
    </x-ui::select-content>
  </x-ui::select>
  <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
  <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::select',
    'description' => 'renders a custom listbox with a trigger, a menu and a hidden form input.',
    'props' => [
      ['name', 'string|null', 'null', 'Form field name for the hidden input.'],
      ['value', 'string|null', 'null', 'Initial selected value. The label is taken from the matching option unless label is set.'],
      ['label', 'string|null', 'null', 'Initial trigger label. Useful for values that are not rendered as visible options.'],
      ['placeholder', 'string', 'Select...', 'Text shown in the trigger when no value is selected.'],
      ['disabled', 'bool', 'false', 'Disables the trigger and blocks opening.'],
    ],
    'events' => [
      ['ui-select-change', '{ value: string }', 'Dispatched when the user selects an option. Bubbles.'],
    ],
    'slots' => [
      ['default', 'Select Trigger and Select Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::select-trigger</code> — combobox button; prop <code>size</code> (<code>default</code>, <code>sm</code>). Add width classes here. The trigger renders the value label, a placeholder or the selected option text with a chevron icon.</li>
        <li><code>x-ui::select-content</code> — listbox panel; opens on trigger click, closes on Escape, Tab or click outside.</li>
        <li><code>x-ui::select-item</code> — option; props <code>value</code> (required) and <code>disabled</code>. Shows a check icon when selected.</li>
        <li><code>x-ui::select-group</code>, <code>x-ui::select-label</code>, <code>x-ui::select-separator</code> — grouping.</li>
      </ul>
      <p class="mt-2">Keyboard: Arrow Up/Down, Home, End, Enter/Space, Escape and letter type-ahead. Programmatic change: <code>Alpine.$data(root).setValue(value)</code> or the <code>ui-select-set</code> event with <code>detail.value</code>. The trigger has <code>role=&quot;combobox&quot;</code> and <code>aria-expanded</code>; items have <code>role=&quot;option&quot;</code> and <code>aria-selected</code>. The hidden input makes the value part of FormData.</p>',
  ])
</div>
