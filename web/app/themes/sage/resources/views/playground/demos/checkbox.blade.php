@php
$c = app(\App\Content\ContentRepository::class)->demo('checkbox')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="states"
  :title="$c['examples']['states']['title']"
  :description="$c['examples']['states']['description'] ?? null"
  :note="$c['examples']['states']['note'] ?? null"
>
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
  id="checkbox-group-with-select-all"
  :title="$c['examples']['checkbox-group-with-select-all']['title']"
  :description="$c['examples']['checkbox-group-with-select-all']['description'] ?? null"
  :note="$c['examples']['checkbox-group-with-select-all']['note'] ?? null"
>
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
  id="reaction-on-change"
  :title="$c['examples']['reaction-on-change']['title']"
  :description="$c['examples']['reaction-on-change']['description'] ?? null"
  :note="$c['examples']['reaction-on-change']['note'] ?? null"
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
  id="with-field-label-and-description"
  :title="$c['examples']['with-field-label-and-description']['title']"
  :description="$c['examples']['with-field-label-and-description']['description'] ?? null"
  :note="$c['examples']['with-field-label-and-description']['note'] ?? null"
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
  id="form-value-and-custom-class"
  :title="$c['examples']['form-value-and-custom-class']['title']"
  :description="$c['examples']['form-value-and-custom-class']['description'] ?? null"
  :note="$c['examples']['form-value-and-custom-class']['note'] ?? null"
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
  'demo' => 'checkbox',
  'title' => 'x-ui::checkbox',
  'props' => [
    ['class', 'string', '—'],
    ['id', 'string|null', 'null'],
    ['name', 'string|null', 'null'],
    ['value', 'string', 'on'],
    ['checked', 'bool', 'false'],
    ['indeterminate', 'bool', 'false'],
    ['disabled', 'bool', 'false'],
  ],
  'events' => [
    ['ui-checkbox-change', '{ checked: boolean, indeterminate: boolean }'],
  ],
])
</div>
