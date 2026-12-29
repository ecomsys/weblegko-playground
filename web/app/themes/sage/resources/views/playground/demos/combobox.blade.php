@php
$c = app(\App\Content\ContentRepository::class)->demo('combobox')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-combobox"
  :title="$c['examples']['basic-combobox']['title']"
  :description="$c['examples']['basic-combobox']['description'] ?? null"
  :note="$c['examples']['basic-combobox']['note'] ?? null"
>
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
  id="initial-value-clear-button-and-trigger"
  :title="$c['examples']['initial-value-clear-button-and-trigger']['title']"
  :description="$c['examples']['initial-value-clear-button-and-trigger']['description'] ?? null"
  :note="$c['examples']['initial-value-clear-button-and-trigger']['note'] ?? null"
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
  id="groups-labels-and-separators"
  :title="$c['examples']['groups-labels-and-separators']['title']"
  :description="$c['examples']['groups-labels-and-separators']['description'] ?? null"
  :note="$c['examples']['groups-labels-and-separators']['note'] ?? null"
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
  id="disabled-combobox"
  :title="$c['examples']['disabled-combobox']['title']"
  :description="$c['examples']['disabled-combobox']['description'] ?? null"
  :note="$c['examples']['disabled-combobox']['note'] ?? null"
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
  id="reaction-on-change-and-programmatic-change"
  :title="$c['examples']['reaction-on-change-and-programmatic-change']['title']"
  :description="$c['examples']['reaction-on-change-and-programmatic-change']['description'] ?? null"
  :note="$c['examples']['reaction-on-change-and-programmatic-change']['note'] ?? null"
>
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
  id="form-submission"
  :title="$c['examples']['form-submission']['title']"
  :description="$c['examples']['form-submission']['description'] ?? null"
  :note="$c['examples']['form-submission']['note'] ?? null"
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
  'demo' => 'combobox',
  'title' => 'x-ui::combobox',
  'props' => [
    ['class', 'string', '—'],
    ['name', 'string|null', 'null'],
    ['value', 'string|null', 'null'],
    ['placeholder', 'string', 'Select...'],
    ['disabled', 'bool', 'false'],
  ],
  'events' => [
    ['ui-combobox-change', '{ value: string, label: string }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
