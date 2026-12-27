<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Switch is a native checkbox with <code>role=&quot;switch&quot;</code> and a styled track and thumb. It works in forms, follows the theme, updates <code>data-state</code> and dispatches <code>ui-switch-change</code>.
  </p>

  <x-playground.example
    title="Basic switches"
    description="Connect a Label with for to the switch id. An initial checked state is set with the checked prop."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <div class="flex items-center gap-2">
          <x-ui::switch id="demo-switch-airplane" name="airplane" />
          <x-ui::label for="demo-switch-airplane">Airplane mode</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::switch id="demo-switch-wifi" name="wifi" checked />
          <x-ui::label for="demo-switch-wifi">Wi-Fi</x-ui::label>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center gap-2">
  <x-ui::switch id="demo-switch-airplane" name="airplane" />
  <x-ui::label for="demo-switch-airplane">Airplane mode</x-ui::label>
</div>

<div class="flex items-center gap-2">
  <x-ui::switch id="demo-switch-wifi" name="wifi" checked />
  <x-ui::label for="demo-switch-wifi">Wi-Fi</x-ui::label>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Sizes and disabled"
    description="Two sizes are available: default and sm. Disabled switches cannot be changed and do not receive focus."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <div class="flex items-center gap-2">
          <x-ui::switch id="demo-switch-default" checked />
          <x-ui::label for="demo-switch-default">Default size</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::switch id="demo-switch-small" size="sm" checked />
          <x-ui::label for="demo-switch-small">Small size</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::switch id="demo-switch-small-off" size="sm" />
          <x-ui::label for="demo-switch-small-off">Small and off</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::switch id="demo-switch-disabled" disabled />
          <x-ui::label for="demo-switch-disabled">Disabled (off)</x-ui::label>
        </div>
        <div class="flex items-center gap-2">
          <x-ui::switch id="demo-switch-disabled-on" checked disabled />
          <x-ui::label for="demo-switch-disabled-on">Disabled (on)</x-ui::label>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::switch id="demo-switch-default" checked />
<x-ui::label for="demo-switch-default">Default size</x-ui::label>

<x-ui::switch id="demo-switch-small" size="sm" checked />
<x-ui::label for="demo-switch-small">Small size</x-ui::label>

<x-ui::switch id="demo-switch-small-off" size="sm" />
<x-ui::label for="demo-switch-small-off">Small and off</x-ui::label>

<x-ui::switch id="demo-switch-disabled" disabled />
<x-ui::label for="demo-switch-disabled">Disabled (off)</x-ui::label>

<x-ui::switch id="demo-switch-disabled-on" checked disabled />
<x-ui::label for="demo-switch-disabled-on">Disabled (on)</x-ui::label>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="With Field, title and description"
    description="Use a horizontal Field with Field Content to place a title and a longer description next to the switch. This is the best layout for settings pages."
    >
    <x-slot:preview>
      <x-ui::field-group class="max-w-md">
        <x-ui::field orientation="horizontal">
          <x-ui::switch id="demo-switch-security" checked />
          <x-ui::field-content>
            <x-ui::field-title>Two-factor authentication</x-ui::field-title>
            <x-ui::field-description>Ask for a code from your authenticator app when you sign in.</x-ui::field-description>
          </x-ui::field-content>
        </x-ui::field>
        <x-ui::field orientation="horizontal">
          <x-ui::switch id="demo-switch-updates" />
          <x-ui::field-content>
            <x-ui::field-title>Automatic updates</x-ui::field-title>
            <x-ui::field-description>Install new releases when they are ready.</x-ui::field-description>
          </x-ui::field-content>
        </x-ui::field>
        <x-ui::field orientation="horizontal" data-disabled="true">
          <x-ui::switch id="demo-switch-locked" checked disabled />
          <x-ui::field-content>
            <x-ui::field-title>Managed by your organization</x-ui::field-title>
            <x-ui::field-description>This setting cannot be changed here.</x-ui::field-description>
          </x-ui::field-content>
        </x-ui::field>
      </x-ui::field-group>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field-group class="max-w-md">
  <x-ui::field orientation="horizontal">
    <x-ui::switch id="demo-switch-security" checked />
    <x-ui::field-content>
      <x-ui::field-title>Two-factor authentication</x-ui::field-title>
      <x-ui::field-description>Ask for a code from your authenticator app when you sign in.</x-ui::field-description>
    </x-ui::field-content>
  </x-ui::field>
  <x-ui::field orientation="horizontal">
    <x-ui::switch id="demo-switch-updates" />
    <x-ui::field-content>
      <x-ui::field-title>Automatic updates</x-ui::field-title>
      <x-ui::field-description>Install new releases when they are ready.</x-ui::field-description>
    </x-ui::field-content>
  </x-ui::field>
  <x-ui::field orientation="horizontal" data-disabled="true">
    <x-ui::switch id="demo-switch-locked" checked disabled />
    <x-ui::field-content>
      <x-ui::field-title>Managed by your organization</x-ui::field-title>
      <x-ui::field-description>This setting cannot be changed here.</x-ui::field-description>
    </x-ui::field-content>
  </x-ui::field>
</x-ui::field-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Reaction on change"
    description="The switch sends ui-switch-change with the new checked boolean. Use it to show a status, reveal related fields or save the setting at once."
    >
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ enabled: true }" x-on:ui-switch-change="enabled = $event.detail.checked">
        <div class="flex items-center gap-2">
          <x-ui::switch id="demo-switch-reactive" name="notifications" value="yes" checked />
          <x-ui::label for="demo-switch-reactive">Email notifications</x-ui::label>
        </div>
        <p class="text-sm text-muted-foreground">Status: <span class="font-medium text-foreground" x-text="enabled ? 'On' : 'Off'">On</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ enabled: true }" x-on:ui-switch-change="enabled = $event.detail.checked">
  <div class="flex items-center gap-2">
    <x-ui::switch id="demo-switch-reactive" name="notifications" value="yes" checked />
    <x-ui::label for="demo-switch-reactive">Email notifications</x-ui::label>
  </div>
  <p class="text-sm text-muted-foreground">Status: <span class="font-medium text-foreground" x-text="enabled ? 'On' : 'Off'">On</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Inside a form"
    description="Switch is a native checkbox, so it submits its name and value when it is on and sends nothing when it is off. This example reads FormData on submit."
    >
    <x-slot:preview>
      <form class="grid max-w-sm gap-3" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = new FormData($event.target).get('newsletter') ? 'newsletter: on' : 'newsletter: off'">
        <div class="flex items-center gap-2">
          <x-ui::switch id="demo-switch-form" name="newsletter" value="yes" checked />
          <x-ui::label for="demo-switch-form">Subscribe to the newsletter</x-ui::label>
        </div>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-3" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = new FormData($event.target).get('newsletter') ? 'newsletter: on' : 'newsletter: off'">
  <div class="flex items-center gap-2">
    <x-ui::switch id="demo-switch-form" name="newsletter" value="yes" checked />
    <x-ui::label for="demo-switch-form">Subscribe to the newsletter</x-ui::label>
  </div>
  <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
  <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::switch',
    'description' => 'renders a hidden native checkbox with role="switch" and a styled track and thumb.',
    'props' => [
      ['id', 'string|null', 'null', 'Id of the native input; connect a label with for.'],
      ['name', 'string|null', 'null', 'Form field name.'],
      ['value', 'string', 'on', 'Value submitted when the switch is on.'],
      ['checked', 'bool', 'false', 'Initial state.'],
      ['disabled', 'bool', 'false', 'Disables the switch.'],
      ['size', 'string', 'default', 'Size: default or sm.'],
    ],
    'events' => [
      ['ui-switch-change', '{ checked: boolean }', 'Dispatched on user change. Bubbles.'],
    ],
    'notes' => 'Other attributes go to the native input (<code>required</code>, <code>aria-label</code>, <code>x-on:change</code>), except <code>class</code>, which is applied to the visual track. <code>data-state</code> on the track and thumb is <code>checked</code> or <code>unchecked</code> and updates on every change. The component is registered as <code>ui::switch</code> because <code>Switch</code> is a reserved word in PHP. It has no label of its own: pair it with <code>x-ui::label</code> or <code>x-ui::field</code>.',
  ])
</div>
