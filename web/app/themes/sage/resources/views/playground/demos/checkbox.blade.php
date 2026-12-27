<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Checkbox is a native checkbox with a styled box. It supports checked, unchecked and indeterminate states, disabled state, groups, native form submission and Alpine binding. State changes dispatch <code>ui-checkbox-change</code>.
  </p>

  <x-playground.example
    title="States"
    description="Unchecked, checked, indeterminate and disabled (unchecked, checked and indeterminate). The indeterminate state shows a minus icon and is used when only some items in a group are selected. Checked and indeterminate boxes use the primary color in light and dark themes; focus-visible shows the ring."
    note="Pass <code>:indeterminate=&quot;true&quot;</code> for the initial mixed state. Clicking an indeterminate checkbox clears the mixed state and checks it.">
    <x-slot:preview>
      <div class="grid gap-3">
        <div class="flex items-center gap-2">
          <x-ui::checkbox id="demo-cb-unchecked" />
          <x-ui::label for="demo-cb-unchecked">Unchecked</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::checkbox id="demo-cb-checked" checked />
          <x-ui::label for="demo-cb-checked">Checked</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::checkbox id="demo-cb-indeterminate" :indeterminate="true" />
          <x-ui::label for="demo-cb-indeterminate">Indeterminate (partially selected)</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::checkbox id="demo-cb-disabled" disabled />
          <x-ui::label for="demo-cb-disabled">Disabled unchecked</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::checkbox id="demo-cb-disabled-checked" checked disabled />
          <x-ui::label for="demo-cb-disabled-checked">Disabled checked</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::checkbox id="demo-cb-disabled-indeterminate" :indeterminate="true" disabled />
          <x-ui::label for="demo-cb-disabled-indeterminate">Disabled indeterminate</x-ui::label>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::checkbox id="demo-cb-unchecked" />
<x-ui::label for="demo-cb-unchecked">Unchecked</x-ui::label>

<x-ui::checkbox id="demo-cb-checked" checked />
<x-ui::label for="demo-cb-checked">Checked</x-ui::label>

<x-ui::checkbox id="demo-cb-indeterminate" :indeterminate="true" />
<x-ui::label for="demo-cb-indeterminate">Indeterminate (partially selected)</x-ui::label>

<x-ui::checkbox id="demo-cb-disabled" disabled />
<x-ui::label for="demo-cb-disabled">Disabled unchecked</x-ui::label>

<x-ui::checkbox id="demo-cb-disabled-checked" checked disabled />
<x-ui::label for="demo-cb-disabled-checked">Disabled checked</x-ui::label>

<x-ui::checkbox id="demo-cb-disabled-indeterminate" :indeterminate="true" disabled />
<x-ui::label for="demo-cb-disabled-indeterminate">Disabled indeterminate</x-ui::label>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Checkbox group with select all"
    description="A live group of notification channels. The first checkbox selects or clears all channels, and shows the indeterminate state while only some channels are selected."
    note="The group state lives in one Alpine scope: <code>x-bind:checked</code> drives each checkbox, and <code>x-effect</code> sets the native <code>indeterminate</code> property on the Select all checkbox. No custom JavaScript is needed.">
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ selected: ['email'], options: ['email', 'sms', 'push'], labels: { email: 'Email', sms: 'SMS', push: 'Push notifications' } }">
        <div class="flex items-center gap-2">
          <x-ui::checkbox id="demo-cb-all" value="all"
            x-bind:checked="selected.length === options.length"
            x-effect="$el.indeterminate = selected.length > 0 && selected.length < options.length"
            x-on:change="selected = $event.target.checked ? [...options] : []" />
          <x-ui::label for="demo-cb-all" class="font-medium">Select all channels</x-ui::label>
        </div>
        <div class="ml-6 grid gap-2">
          <template x-for="opt in options" :key="opt">
            <div class="flex items-center gap-2">
              <x-ui::checkbox x-bind:id="'demo-cb-' + opt" x-bind:value="opt"
                x-bind:checked="selected.includes(opt)"
                x-on:change="$event.target.checked ? selected.push(opt) : selected = selected.filter(item => item !== opt)" />
              <x-ui::label x-bind:for="'demo-cb-' + opt" x-text="labels[opt]"></x-ui::label>
            </div>
          </template>
        </div>
        <p class="text-sm text-muted-foreground">Selected: <span class="font-medium text-foreground" x-text="selected.join(', ') || 'none'">email</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ selected: ['email'], options: ['email', 'sms', 'push'], labels: { email: 'Email', sms: 'SMS', push: 'Push notifications' } }">
  <div class="flex items-center gap-2">
    <x-ui::checkbox id="demo-cb-all" value="all"
      x-bind:checked="selected.length === options.length"
      x-effect="$el.indeterminate = selected.length > 0 && selected.length < options.length"
      x-on:change="selected = $event.target.checked ? [...options] : []" />
    <x-ui::label for="demo-cb-all" class="font-medium">Select all channels</x-ui::label>
  </div>
  <div class="ml-6 grid gap-2">
    <template x-for="opt in options" :key="opt">
      <div class="flex items-center gap-2">
        <x-ui::checkbox x-bind:id="'demo-cb-' + opt" x-bind:value="opt"
          x-bind:checked="selected.includes(opt)"
          x-on:change="$event.target.checked ? selected.push(opt) : selected = selected.filter(item => item !== opt)" />
        <x-ui::label x-bind:for="'demo-cb-' + opt" x-text="labels[opt]"></x-ui::label>
      </div>
    </template>
  </div>
  <p class="text-sm text-muted-foreground">Selected: <span class="font-medium text-foreground" x-text="selected.join(', ') || 'none'">email</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Reaction on change"
    description="Listen to ui-checkbox-change to update your own state, enable a button or send a request. The event detail contains checked and indeterminate booleans."
    >
    <x-slot:preview>
      <div class="grid gap-3" x-data="{ enabled: true, changes: 0 }" x-on:ui-checkbox-change="enabled = $event.detail.checked; changes++">
        <div class="flex items-center gap-2">
          <x-ui::checkbox id="demo-cb-reactive" checked />
          <x-ui::label for="demo-cb-reactive">Subscribe to product updates</x-ui::label>
        </div>
        <p class="text-sm text-muted-foreground">
          State: <span class="font-medium text-foreground" x-text="enabled ? 'checked' : 'unchecked'">checked</span>
          · Changes: <span class="font-medium text-foreground" x-text="changes">0</span>
        </p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-3" x-data="{ enabled: true, changes: 0 }" x-on:ui-checkbox-change="enabled = $event.detail.checked; changes++">
  <div class="flex items-center gap-2">
    <x-ui::checkbox id="demo-cb-reactive" checked />
    <x-ui::label for="demo-cb-reactive">Subscribe to product updates</x-ui::label>
  </div>
  <p class="text-sm text-muted-foreground">
    State: <span class="font-medium text-foreground" x-text="enabled ? 'checked' : 'unchecked'">checked</span>
    · Changes: <span class="font-medium text-foreground" x-text="changes">0</span>
  </p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="With Field, Label and description"
    description="Use Field with horizontal orientation for checkboxes that need a title and a longer description. Field Title and Field Description stay aligned with the box."
    >
    <x-slot:preview>
      <x-ui::field-group class="max-w-md">
        <x-ui::field orientation="horizontal">
          <x-ui::checkbox id="demo-cb-terms" />
          <x-ui::field-content>
            <x-ui::field-title>Accept terms and conditions</x-ui::field-title>
            <x-ui::field-description>You agree to the <a href="#example">terms of service</a> and the privacy policy.</x-ui::field-description>
          </x-ui::field-content>
        </x-ui::field>

        <x-ui::field orientation="horizontal">
          <x-ui::checkbox id="demo-cb-marketing" checked />
          <x-ui::field-content>
            <x-ui::field-title>Marketing emails</x-ui::field-title>
            <x-ui::field-description>Product news, tips and event invitations. You can unsubscribe at any time.</x-ui::field-description>
          </x-ui::field-content>
        </x-ui::field>

        <x-ui::field orientation="horizontal" data-disabled="true">
          <x-ui::checkbox id="demo-cb-locked" checked disabled />
          <x-ui::field-content>
            <x-ui::field-title>Account updates</x-ui::field-title>
            <x-ui::field-description>Security and billing notices are always sent.</x-ui::field-description>
          </x-ui::field-content>
        </x-ui::field>
      </x-ui::field-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field orientation="horizontal">
  <x-ui::checkbox id="demo-cb-terms" />
  <x-ui::field-content>
    <x-ui::field-title>Accept terms and conditions</x-ui::field-title>
    <x-ui::field-description>You agree to the <a href="#example">terms of service</a> and the privacy policy.</x-ui::field-description>
  </x-ui::field-content>
</x-ui::field>

<x-ui::field orientation="horizontal">
  <x-ui::checkbox id="demo-cb-marketing" checked />
  <x-ui::field-content>
    <x-ui::field-title>Marketing emails</x-ui::field-title>
    <x-ui::field-description>Product news, tips and event invitations. You can unsubscribe at any time.</x-ui::field-description>
  </x-ui::field-content>
</x-ui::field>

<x-ui::field orientation="horizontal" data-disabled="true">
  <x-ui::checkbox id="demo-cb-locked" checked disabled />
  <x-ui::field-content>
    <x-ui::field-title>Account updates</x-ui::field-title>
    <x-ui::field-description>Security and billing notices are always sent.</x-ui::field-description>
  </x-ui::field-content>
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Form value and custom class"
    description="Checkbox submits its value with a normal form when checked. Pass classes to change the box style; the class is applied to the visual box, not the native input."
    >
    <x-slot:preview>
      <div class="grid max-w-md gap-4">
        <form class="flex flex-wrap items-center gap-3" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = new FormData($event.target).get('remember') ? 'remember: on' : 'remember: off'">
          <div class="flex items-center gap-2">
            <x-ui::checkbox id="demo-cb-form" name="remember" value="yes" checked />
            <x-ui::label for="demo-cb-form">Remember me</x-ui::label>
          </div>
          <x-ui::button type="submit" variant="outline" size="sm">Submit</x-ui::button>
          <p class="w-full text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
        </form>
        <div class="flex items-center gap-2">
          <x-ui::checkbox id="demo-cb-custom" class="rounded-md" aria-label="Rounded square checkbox" />
          <x-ui::label for="demo-cb-custom">Custom class on the box (rounded-md)</x-ui::label>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="flex flex-wrap items-center gap-3" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = new FormData($event.target).get('remember') ? 'remember: on' : 'remember: off'">
  <div class="flex items-center gap-2">
    <x-ui::checkbox id="demo-cb-form" name="remember" value="yes" checked />
    <x-ui::label for="demo-cb-form">Remember me</x-ui::label>
  </div>
  <x-ui::button type="submit" variant="outline" size="sm">Submit</x-ui::button>
  <p class="w-full text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
</form>

<x-ui::checkbox id="demo-cb-custom" class="rounded-md" aria-label="Rounded square checkbox" />
<x-ui::label for="demo-cb-custom">Custom class on the box (rounded-md)</x-ui::label>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::checkbox',
    'description' => 'renders a hidden native checkbox with a styled box and an icon indicator.',
    'props' => [
      ['id', 'string|null', 'null', 'Id of the native input; connect a label with for.'],
      ['name', 'string|null', 'null', 'Form field name.'],
      ['value', 'string', 'on', 'Value submitted when the checkbox is checked.'],
      ['checked', 'bool', 'false', 'Initial checked state.'],
      ['indeterminate', 'bool', 'false', 'Initial mixed state. Shows a minus icon.'],
      ['disabled', 'bool', 'false', 'Disables the checkbox.'],
    ],
    'events' => [
      ['ui-checkbox-change', '{ checked: boolean, indeterminate: boolean }', 'Dispatched on user change. Bubbles.'],
    ],
    'notes' => 'Other attributes are passed to the native input (<code>required</code>, <code>aria-label</code>, <code>x-model</code>, <code>x-on:change</code>, <code>x-bind:checked</code>, <code>x-effect</code>), except <code>class</code>, which is applied to the visual box. Native <code>change</code> events bubble. <code>data-state</code> on the visual box is <code>checked</code>, <code>unchecked</code> or <code>indeterminate</code>. Use <code>x-effect=&quot;$el.indeterminate = ...&quot;</code> to control the mixed state from a group. The visual box is 1rem; there are no size variants.',
  ])
</div>
