@php
$c = app(\App\Content\ContentRepository::class)->demo('product-variants');
$variantGroups = [
    ['name' => 'color', 'label' => 'Color', 'type' => 'color', 'value' => 'black', 'options' => [
        ['value' => 'black', 'label' => 'Black', 'color' => '#111827'],
        ['value' => 'white', 'label' => 'White', 'color' => '#f9fafb'],
        ['value' => 'red', 'label' => 'Red', 'color' => '#dc2626'],
        ['value' => 'navy', 'label' => 'Navy', 'color' => '#1e3a8a'],
    ]],
    ['name' => 'size', 'label' => 'Size', 'value' => 'm', 'options' => [
        ['value' => 's', 'label' => 'S'],
        ['value' => 'm', 'label' => 'M'],
        ['value' => 'l', 'label' => 'L'],
        ['value' => 'xl', 'label' => 'XL', 'disabled' => true],
    ]],
];
$unavailable = [
    ['color' => 'red', 'size' => 'l'],
    ['color' => 'white', 'size' => 'm'],
];
$emptyGroups = [
    ['name' => 'color', 'label' => 'Color', 'type' => 'color', 'options' => $variantGroups[0]['options']],
    ['name' => 'size', 'label' => 'Size', 'options' => $variantGroups[1]['options']],
];
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic-variants" :title="$c['examples']['basic-variants']['title']" :description="$c['examples']['basic-variants']['description'] ?? null" :note="$c['examples']['basic-variants']['note'] ?? null">
    <x-slot:preview>
      <div class="flex max-w-md flex-col gap-4" x-data="{ values: { color: 'black', size: 'm' } }" x-on:ui-variants-change="values = $event.detail.values">
        <x-ui::product-variants :groups="$variantGroups" label="Product options" />
        <p class="text-sm text-muted-foreground">Selected: <span class="font-medium text-foreground" x-text="JSON.stringify(values)">{&quot;color&quot;:&quot;black&quot;,&quot;size&quot;:&quot;m&quot;}</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ values: { color: 'black', size: 'm' } }" x-on:ui-variants-change="values = $event.detail.values">
  <x-ui::product-variants :groups="[
    ['name' => 'color', 'label' => 'Color', 'type' => 'color', 'value' => 'black', 'options' => [
      ['value' => 'black', 'label' => 'Black', 'color' => '#111827'],
      ['value' => 'white', 'label' => 'White', 'color' => '#f9fafb'],
    ]],
    ['name' => 'size', 'label' => 'Size', 'value' => 'm', 'options' => ['s', 'm', 'l']],
  ]" label="Product options" />
  <p>Selected: <span x-text="JSON.stringify(values)"></span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="unavailable-combinations" :title="$c['examples']['unavailable-combinations']['title']" :description="$c['examples']['unavailable-combinations']['description'] ?? null" :note="$c['examples']['unavailable-combinations']['note'] ?? null">
    <x-slot:preview>
      <x-ui::product-variants :groups="$variantGroups" :unavailable="$unavailable" class="max-w-md" label="Product options" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::product-variants :groups="$groups" :unavailable="[
  ['color' => 'red', 'size' => 'l'],
  ['color' => 'white', 'size' => 'm'],
]" label="Product options" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="clearable" :title="$c['examples']['clearable']['title']" :description="$c['examples']['clearable']['description'] ?? null" :note="$c['examples']['clearable']['note'] ?? null">
    <x-slot:preview>
      <x-ui::product-variants :groups="$emptyGroups" :clearable="true" class="max-w-md" label="Product options" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::product-variants :groups="$groups" :clearable="true" label="Product options" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="states" :title="$c['examples']['states']['title']" :description="$c['examples']['states']['description'] ?? null" :note="$c['examples']['states']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-6">
        <x-ui::product-variants :groups="$variantGroups" disabled class="max-w-md" label="Disabled options" />
        <x-ui::product-variants :groups="$variantGroups" readonly class="max-w-md" label="Read-only options" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::product-variants :groups="$groups" disabled label="Disabled options" />
<x-ui::product-variants :groups="$groups" readonly label="Read-only options" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="inside-a-form" :title="$c['examples']['inside-a-form']['title']" :description="$c['examples']['inside-a-form']['description'] ?? null" :note="$c['examples']['inside-a-form']['note'] ?? null">
    <x-slot:preview>
      <form class="grid max-w-md gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::product-variants name="variant" :groups="$variantGroups" label="Product options" />
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm break-all text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form x-data="{ result: '' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::product-variants name="variant" :groups="$groups" label="Product options" />
  <x-ui::button type="submit" variant="outline">Submit</x-ui::button>
  <p x-text="result"></p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'product-variants',
  'title' => 'x-ui::product-variants',
  'props' => [
    ['class', 'string', '—'],
    ['groups', 'array', '[]'],
    ['name', 'string|null', 'null'],
    ['disabled', 'bool', 'false'],
    ['readonly', 'bool', 'false'],
    ['invalid', 'bool', 'false'],
    ['clearable', 'bool', 'true'],
    ['label', 'string', 'Product options'],
    ['unavailable', 'array', '[]'],
  ],
  'events' => [
    ['ui-variants-change', '{ values: Record<string, string|null> }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
