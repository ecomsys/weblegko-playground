@php
$c = app(\App\Content\ContentRepository::class)->demo('select')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-select"
  :title="$c['examples']['basic-select']['title']"
  :description="$c['examples']['basic-select']['description'] ?? null"
  :note="$c['examples']['basic-select']['note'] ?? null"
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
  id="groups-labels-and-separators"
  :title="$c['examples']['groups-labels-and-separators']['title']"
  :description="$c['examples']['groups-labels-and-separators']['description'] ?? null"
  :note="$c['examples']['groups-labels-and-separators']['note'] ?? null"
>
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
  id="sizes-and-widths"
  :title="$c['examples']['sizes-and-widths']['title']"
  :description="$c['examples']['sizes-and-widths']['description'] ?? null"
  :note="$c['examples']['sizes-and-widths']['note'] ?? null"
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
  id="disabled-invalid-and-field"
  :title="$c['examples']['disabled-invalid-and-field']['title']"
  :description="$c['examples']['disabled-invalid-and-field']['description'] ?? null"
  :note="$c['examples']['disabled-invalid-and-field']['note'] ?? null"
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
  id="reaction-on-change-and-programmatic-change"
  :title="$c['examples']['reaction-on-change-and-programmatic-change']['title']"
  :description="$c['examples']['reaction-on-change-and-programmatic-change']['description'] ?? null"
  :note="$c['examples']['reaction-on-change-and-programmatic-change']['note'] ?? null"
>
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
  id="long-list"
  :title="$c['examples']['long-list']['title']"
  :description="$c['examples']['long-list']['description'] ?? null"
  :note="$c['examples']['long-list']['note'] ?? null"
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
  id="form-submission"
  :title="$c['examples']['form-submission']['title']"
  :description="$c['examples']['form-submission']['description'] ?? null"
  :note="$c['examples']['form-submission']['note'] ?? null"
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
  'demo' => 'select',
  'title' => 'x-ui::select',
  'props' => [
    ['class', 'string', '—'],
    ['name', 'string|null', 'null'],
    ['value', 'string|null', 'null'],
    ['label', 'string|null', 'null'],
    ['placeholder', 'string', 'Select...'],
    ['disabled', 'bool', 'false'],
  ],
  'events' => [
    ['ui-select-change', '{ value: string }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
