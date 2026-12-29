@php
$c = app(\App\Content\ContentRepository::class)->demo('switch')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-switches"
  :title="$c['examples']['basic-switches']['title']"
  :description="$c['examples']['basic-switches']['description'] ?? null"
  :note="$c['examples']['basic-switches']['note'] ?? null"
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
  id="sizes-and-disabled"
  :title="$c['examples']['sizes-and-disabled']['title']"
  :description="$c['examples']['sizes-and-disabled']['description'] ?? null"
  :note="$c['examples']['sizes-and-disabled']['note'] ?? null"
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
  id="with-field-title-and-description"
  :title="$c['examples']['with-field-title-and-description']['title']"
  :description="$c['examples']['with-field-title-and-description']['description'] ?? null"
  :note="$c['examples']['with-field-title-and-description']['note'] ?? null"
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
  id="reaction-on-change"
  :title="$c['examples']['reaction-on-change']['title']"
  :description="$c['examples']['reaction-on-change']['description'] ?? null"
  :note="$c['examples']['reaction-on-change']['note'] ?? null"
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
  id="inside-a-form"
  :title="$c['examples']['inside-a-form']['title']"
  :description="$c['examples']['inside-a-form']['description'] ?? null"
  :note="$c['examples']['inside-a-form']['note'] ?? null"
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
  'demo' => 'switch',
  'title' => 'x-ui::switch',
  'props' => [
    ['class', 'string', '—'],
    ['id', 'string|null', 'null'],
    ['name', 'string|null', 'null'],
    ['value', 'string', 'on'],
    ['checked', 'bool', 'false'],
    ['disabled', 'bool', 'false'],
    ['size', 'string', 'default'],
  ],
  'events' => [
    ['ui-switch-change', '{ checked: boolean }'],
  ],
])
</div>
