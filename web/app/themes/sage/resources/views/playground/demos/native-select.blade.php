@php
$c = app(\App\Content\ContentRepository::class)->demo('native-select')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-native-select"
  :title="$c['examples']['basic-native-select']['title']"
  :description="$c['examples']['basic-native-select']['description'] ?? null"
  :note="$c['examples']['basic-native-select']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::native-select class="w-56" aria-label="Select a fruit">
        <x-ui::native-select-option value="apple">Apple</x-ui::native-select-option>
        <x-ui::native-select-option value="banana">Banana</x-ui::native-select-option>
        <x-ui::native-select-option value="blueberry">Blueberry</x-ui::native-select-option>
        <x-ui::native-select-option value="grapes">Grapes</x-ui::native-select-option>
      </x-ui::native-select>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::native-select class="w-56" aria-label="Select a fruit">
  <x-ui::native-select-option value="apple">Apple</x-ui::native-select-option>
  <x-ui::native-select-option value="banana">Banana</x-ui::native-select-option>
  <x-ui::native-select-option value="blueberry">Blueberry</x-ui::native-select-option>
  <x-ui::native-select-option value="grapes">Grapes</x-ui::native-select-option>
</x-ui::native-select>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="option-groups-and-disabled-options"
  :title="$c['examples']['option-groups-and-disabled-options']['title']"
  :description="$c['examples']['option-groups-and-disabled-options']['description'] ?? null"
  :note="$c['examples']['option-groups-and-disabled-options']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::native-select aria-label="Select food">
          <x-ui::native-select-option value="" disabled>Select food</x-ui::native-select-option>
          <x-ui::native-select-optgroup label="Fruits">
            <x-ui::native-select-option value="apple">Apple</x-ui::native-select-option>
            <x-ui::native-select-option value="banana">Banana</x-ui::native-select-option>
          </x-ui::native-select-optgroup>
          <x-ui::native-select-optgroup label="Vegetables">
            <x-ui::native-select-option value="carrot">Carrot</x-ui::native-select-option>
            <x-ui::native-select-option value="potato">Potato</x-ui::native-select-option>
            <x-ui::native-select-option value="onion" disabled>Onion (disabled)</x-ui::native-select-option>
          </x-ui::native-select-optgroup>
          <x-ui::native-select-optgroup label="Unavailable" disabled>
            <x-ui::native-select-option value="truffle">Truffle</x-ui::native-select-option>
          </x-ui::native-select-optgroup>
        </x-ui::native-select>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::native-select aria-label="Select food">
  <x-ui::native-select-option value="" disabled>Select food</x-ui::native-select-option>
  <x-ui::native-select-optgroup label="Fruits">
    <x-ui::native-select-option value="apple">Apple</x-ui::native-select-option>
    <x-ui::native-select-option value="banana">Banana</x-ui::native-select-option>
  </x-ui::native-select-optgroup>
  <x-ui::native-select-optgroup label="Vegetables">
    <x-ui::native-select-option value="carrot">Carrot</x-ui::native-select-option>
    <x-ui::native-select-option value="potato">Potato</x-ui::native-select-option>
    <x-ui::native-select-option value="onion" disabled>Onion (disabled)</x-ui::native-select-option>
  </x-ui::native-select-optgroup>
  <x-ui::native-select-optgroup label="Unavailable" disabled>
    <x-ui::native-select-option value="truffle">Truffle</x-ui::native-select-option>
  </x-ui::native-select-optgroup>
</x-ui::native-select>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="sizes-and-widths"
  :title="$c['examples']['sizes-and-widths']['title']"
  :description="$c['examples']['sizes-and-widths']['description'] ?? null"
  :note="$c['examples']['sizes-and-widths']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-4">
        <x-ui::native-select class="w-44" aria-label="Default size">
          <x-ui::native-select-option>Default size</x-ui::native-select-option>
        </x-ui::native-select>
        <x-ui::native-select size="sm" class="w-40" aria-label="Small size">
          <x-ui::native-select-option>Small size</x-ui::native-select-option>
        </x-ui::native-select>
        <x-ui::native-select class="w-72" aria-label="Wide select">
          <x-ui::native-select-option>Wide select (w-72)</x-ui::native-select-option>
        </x-ui::native-select>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::native-select class="w-44" aria-label="Default size">
  <x-ui::native-select-option>Default size</x-ui::native-select-option>
</x-ui::native-select>

<x-ui::native-select size="sm" class="w-40" aria-label="Small size">
  <x-ui::native-select-option>Small size</x-ui::native-select-option>
</x-ui::native-select>

<x-ui::native-select class="w-72" aria-label="Wide select">
  <x-ui::native-select-option>Wide select (w-72)</x-ui::native-select-option>
</x-ui::native-select>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="disabled-invalid-and-field"
  :title="$c['examples']['disabled-invalid-and-field']['title']"
  :description="$c['examples']['disabled-invalid-and-field']['description'] ?? null"
  :note="$c['examples']['disabled-invalid-and-field']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-5">
        <x-ui::field>
          <x-ui::field-label for="demo-native-role">Role</x-ui::field-label>
          <x-ui::native-select id="demo-native-role" name="role" class="w-full">
            <x-ui::native-select-option value="viewer">Viewer</x-ui::native-select-option>
            <x-ui::native-select-option value="editor" selected>Editor</x-ui::native-select-option>
            <x-ui::native-select-option value="admin">Admin</x-ui::native-select-option>
          </x-ui::native-select>
          <x-ui::field-description>Editors can change content but not billing.</x-ui::field-description>
        </x-ui::field>

        <x-ui::field invalid>
          <x-ui::field-label for="demo-native-plan">Plan</x-ui::field-label>
          <x-ui::native-select id="demo-native-plan" aria-invalid="true" class="w-full">
            <x-ui::native-select-option value="">Select a plan</x-ui::native-select-option>
            <x-ui::native-select-option value="starter">Starter</x-ui::native-select-option>
            <x-ui::native-select-option value="pro">Pro</x-ui::native-select-option>
          </x-ui::native-select>
          <x-ui::field-error :errors="['Choose a plan to continue.']" />
        </x-ui::field>

        <x-ui::field data-disabled="true">
          <x-ui::field-label for="demo-native-disabled">Region</x-ui::field-label>
          <x-ui::native-select id="demo-native-disabled" disabled class="w-full">
            <x-ui::native-select-option>Europe</x-ui::native-select-option>
          </x-ui::native-select>
        </x-ui::field>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field>
  <x-ui::field-label for="demo-native-role">Role</x-ui::field-label>
  <x-ui::native-select id="demo-native-role" name="role" class="w-full">
    <x-ui::native-select-option value="viewer">Viewer</x-ui::native-select-option>
    <x-ui::native-select-option value="editor" selected>Editor</x-ui::native-select-option>
    <x-ui::native-select-option value="admin">Admin</x-ui::native-select-option>
  </x-ui::native-select>
  <x-ui::field-description>Editors can change content but not billing.</x-ui::field-description>
</x-ui::field>

<x-ui::field invalid>
  <x-ui::field-label for="demo-native-plan">Plan</x-ui::field-label>
  <x-ui::native-select id="demo-native-plan" aria-invalid="true" class="w-full">
    <x-ui::native-select-option value="">Select a plan</x-ui::native-select-option>
    <x-ui::native-select-option value="starter">Starter</x-ui::native-select-option>
    <x-ui::native-select-option value="pro">Pro</x-ui::native-select-option>
  </x-ui::native-select>
  <x-ui::field-error :errors="['Choose a plan to continue.']" />
</x-ui::field>

<x-ui::field data-disabled="true">
  <x-ui::field-label for="demo-native-disabled">Region</x-ui::field-label>
  <x-ui::native-select id="demo-native-disabled" disabled class="w-full">
    <x-ui::native-select-option>Europe</x-ui::native-select-option>
  </x-ui::native-select>
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="reactive-value-and-form-submission"
  :title="$c['examples']['reactive-value-and-form-submission']['title']"
  :description="$c['examples']['reactive-value-and-form-submission']['description'] ?? null"
  :note="$c['examples']['reactive-value-and-form-submission']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ role: 'editor' }">
        <x-ui::label for="demo-native-reactive">Role</x-ui::label>
        <x-ui::native-select id="demo-native-reactive" name="role" x-model="role" class="w-full">
          <x-ui::native-select-option value="viewer">Viewer</x-ui::native-select-option>
          <x-ui::native-select-option value="editor" selected>Editor</x-ui::native-select-option>
          <x-ui::native-select-option value="admin">Admin</x-ui::native-select-option>
        </x-ui::native-select>
        <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="role">editor</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ role: 'editor' }">
  <x-ui::label for="demo-native-reactive">Role</x-ui::label>
  <x-ui::native-select id="demo-native-reactive" name="role" x-model="role" class="w-full">
    <x-ui::native-select-option value="viewer">Viewer</x-ui::native-select-option>
    <x-ui::native-select-option value="editor" selected>Editor</x-ui::native-select-option>
    <x-ui::native-select-option value="admin">Admin</x-ui::native-select-option>
  </x-ui::native-select>
  <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="role">editor</span></p>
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
      <form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::field>
          <x-ui::field-label for="demo-native-form">Timezone</x-ui::field-label>
          <x-ui::native-select id="demo-native-form" name="timezone" class="w-full">
            <x-ui::native-select-option value="est">Eastern Standard Time</x-ui::native-select-option>
            <x-ui::native-select-option value="cet" selected>Central European Time</x-ui::native-select-option>
            <x-ui::native-select-option value="jst">Japan Standard Time</x-ui::native-select-option>
          </x-ui::native-select>
        </x-ui::field>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::field>
    <x-ui::field-label for="demo-native-form">Timezone</x-ui::field-label>
    <x-ui::native-select id="demo-native-form" name="timezone" class="w-full">
      <x-ui::native-select-option value="est">Eastern Standard Time</x-ui::native-select-option>
      <x-ui::native-select-option value="cet" selected>Central European Time</x-ui::native-select-option>
      <x-ui::native-select-option value="jst">Japan Standard Time</x-ui::native-select-option>
    </x-ui::native-select>
  </x-ui::field>
  <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
  <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'native-select',
  'title' => 'x-ui::native-select',
  'props' => [
    ['size', 'string', 'default'],
    ['class', 'string', '—'],
    ['other attributes', 'attributes', '—'],
  ],
  'events' => [
    ['change', 'native Event'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
