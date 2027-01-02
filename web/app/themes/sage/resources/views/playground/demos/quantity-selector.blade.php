@php
$c = app(\App\Content\ContentRepository::class)->demo('quantity-selector');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic-quantity" :title="$c['examples']['basic-quantity']['title']" :description="$c['examples']['basic-quantity']['description'] ?? null" :note="$c['examples']['basic-quantity']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-3" x-data="{ last: '1' }" x-on:ui-quantity-change="last = $event.detail.value">
        <x-ui::quantity-selector name="quantity" :value="1" />
        <p class="text-sm text-muted-foreground">Current value: <span class="font-medium text-foreground" x-text="last">1</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ last: '1' }" x-on:ui-quantity-change="last = $event.detail.value">
  <x-ui::quantity-selector name="quantity" :value="1" />
  <p>Current value: <span x-text="last">1</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="min-max-step" :title="$c['examples']['min-max-step']['title']" :description="$c['examples']['min-max-step']['description'] ?? null" :note="$c['examples']['min-max-step']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap gap-6">
        <x-ui::quantity-selector name="qty" :value="3" :min="1" :max="10" :step="2" />
        <x-ui::quantity-selector name="bundle" :value="5" :min="5" :max="20" :step="5" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::quantity-selector name="qty" :value="3" :min="1" :max="10" :step="2" />
<x-ui::quantity-selector :value="5" :min="5" :max="20" :step="5" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="sizes" :title="$c['examples']['sizes']['title']" :description="$c['examples']['sizes']['description'] ?? null" :note="$c['examples']['sizes']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap items-end gap-6">
        <x-ui::quantity-selector :value="1" size="sm" />
        <x-ui::quantity-selector :value="1" size="default" />
        <x-ui::quantity-selector :value="1" size="lg" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::quantity-selector :value="1" size="sm" />
<x-ui::quantity-selector :value="1" size="default" />
<x-ui::quantity-selector :value="1" size="lg" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="states" :title="$c['examples']['states']['title']" :description="$c['examples']['states']['description'] ?? null" :note="$c['examples']['states']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-3">
        <x-ui::quantity-selector :value="4" disabled />
        <x-ui::quantity-selector :value="4" readonly />
        <x-ui::quantity-selector :value="4" invalid />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::quantity-selector :value="4" disabled />
<x-ui::quantity-selector :value="4" readonly />
<x-ui::quantity-selector :value="4" invalid />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="inside-a-form" :title="$c['examples']['inside-a-form']['title']" :description="$c['examples']['inside-a-form']['description'] ?? null" :note="$c['examples']['inside-a-form']['note'] ?? null">
    <x-slot:preview>
      <form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::field>
          <x-ui::field-label for="demo-qty">Quantity</x-ui::field-label>
          <x-ui::quantity-selector id="demo-qty" name="quantity" :value="2" :min="1" :max="10" />
          <x-ui::field-description>Use the buttons, type a number or use ArrowUp/ArrowDown.</x-ui::field-description>
        </x-ui::field>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form x-data="{ result: '' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::field>
    <x-ui::field-label for="demo-qty">Quantity</x-ui::field-label>
    <x-ui::quantity-selector id="demo-qty" name="quantity" :value="2" :min="1" :max="10" />
  </x-ui::field>
  <x-ui::button type="submit" variant="outline">Submit</x-ui::button>
  <p x-text="result"></p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'quantity-selector',
  'title' => 'x-ui::quantity-selector',
  'props' => [
    ['class', 'string', '—'],
    ['name', 'string|null', 'null'],
    ['value', 'int', '1'],
    ['min', 'int', '1'],
    ['max', 'int|null', 'null'],
    ['step', 'int', '1'],
    ['disabled', 'bool', 'false'],
    ['readonly', 'bool', 'false'],
    ['invalid', 'bool', 'false'],
    ['id', 'string|null', 'null'],
    ['size', 'string', 'default'],
    ['decreaseLabel', 'string', 'Decrease quantity'],
    ['increaseLabel', 'string', 'Increase quantity'],
  ],
  'events' => [
    ['ui-quantity-change', '{ value: number }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
