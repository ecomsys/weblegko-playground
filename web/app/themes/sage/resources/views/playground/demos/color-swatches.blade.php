@php
$c = app(\App\Content\ContentRepository::class)->demo('color-swatches');
$colors = [
    ['value' => 'black', 'label' => 'Black', 'color' => '#111827'],
    ['value' => 'white', 'label' => 'White', 'color' => '#f9fafb'],
    ['value' => 'navy', 'label' => 'Navy', 'color' => '#1e3a8a'],
    ['value' => 'red', 'label' => 'Red', 'color' => '#dc2626'],
    ['value' => 'emerald', 'label' => 'Emerald', 'color' => '#10b981', 'disabled' => true],
];
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic-swatches" :title="$c['examples']['basic-swatches']['title']" :description="$c['examples']['basic-swatches']['description'] ?? null" :note="$c['examples']['basic-swatches']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-3" x-data="{ last: 'black' }" x-on:ui-color-change="last = $event.detail.value">
        <x-ui::color-swatches name="color" value="black" :options="$colors" label="Color" />
        <p class="text-sm text-muted-foreground">Selected: <span class="font-medium text-foreground" x-text="last">black</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ last: 'black' }" x-on:ui-color-change="last = $event.detail.value">
  <x-ui::color-swatches name="color" value="black" :options="[
    ['value' => 'black', 'label' => 'Black', 'color' => '#111827'],
    ['value' => 'white', 'label' => 'White', 'color' => '#f9fafb'],
    ['value' => 'navy', 'label' => 'Navy', 'color' => '#1e3a8a'],
    ['value' => 'red', 'label' => 'Red', 'color' => '#dc2626'],
  ]" label="Color" />
  <p>Selected: <span x-text="last">black</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="shapes" :title="$c['examples']['shapes']['title']" :description="$c['examples']['shapes']['description'] ?? null" :note="$c['examples']['shapes']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-8">
        <x-ui::color-swatches :options="$colors" value="navy" shape="circle" label="Circle swatches" />
        <x-ui::color-swatches :options="$colors" value="navy" shape="rounded" label="Rounded swatches" />
        <x-ui::color-swatches :options="$colors" value="navy" shape="square" label="Square swatches" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::color-swatches :options="$colors" value="navy" shape="circle" label="Circle swatches" />
<x-ui::color-swatches :options="$colors" value="navy" shape="rounded" label="Rounded swatches" />
<x-ui::color-swatches :options="$colors" value="navy" shape="square" label="Square swatches" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="sizes" :title="$c['examples']['sizes']['title']" :description="$c['examples']['sizes']['description'] ?? null" :note="$c['examples']['sizes']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-8">
        <x-ui::color-swatches :options="$colors" value="black" size="sm" label="Small swatches" />
        <x-ui::color-swatches :options="$colors" value="black" size="default" label="Default swatches" />
        <x-ui::color-swatches :options="$colors" value="black" size="lg" label="Large swatches" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::color-swatches :options="$colors" value="black" size="sm" label="Small swatches" />
<x-ui::color-swatches :options="$colors" value="black" size="default" label="Default swatches" />
<x-ui::color-swatches :options="$colors" value="black" size="lg" label="Large swatches" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="labels-disabled" :title="$c['examples']['labels-disabled']['title']" :description="$c['examples']['labels-disabled']['description'] ?? null" :note="$c['examples']['labels-disabled']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-5">
        <x-ui::color-swatches :options="$colors" value="emerald" :show-labels="true" label="With labels" />
        <x-ui::color-swatches :options="$colors" value="red" disabled label="Disabled group" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::color-swatches :options="$colors" value="emerald" :show-labels="true" label="With labels" />
<x-ui::color-swatches :options="$colors" value="red" disabled label="Disabled group" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="inside-a-form" :title="$c['examples']['inside-a-form']['title']" :description="$c['examples']['inside-a-form']['description'] ?? null" :note="$c['examples']['inside-a-form']['note'] ?? null">
    <x-slot:preview>
      <form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::field>
          <x-ui::field-label>Color</x-ui::field-label>
          <x-ui::color-swatches name="color" value="navy" :options="$colors" label="Color" />
          <x-ui::field-description>Keyboard: arrow keys move between options.</x-ui::field-description>
        </x-ui::field>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form x-data="{ result: '' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::field>
    <x-ui::field-label>Color</x-ui::field-label>
    <x-ui::color-swatches name="color" value="navy" :options="$colors" label="Color" />
  </x-ui::field>
  <x-ui::button type="submit" variant="outline">Submit</x-ui::button>
  <p x-text="result"></p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'color-swatches',
  'title' => 'x-ui::color-swatches',
  'props' => [
    ['class', 'string', '—'],
    ['name', 'string|null', 'null'],
    ['value', 'string|null', 'null'],
    ['options', 'array', '[]'],
    ['shape', 'string', 'circle'],
    ['size', 'string', 'default'],
    ['disabled', 'bool', 'false'],
    ['readonly', 'bool', 'false'],
    ['invalid', 'bool', 'false'],
    ['required', 'bool', 'false'],
    ['showLabels', 'bool', 'false'],
    ['label', 'string', 'Color'],
  ],
  'events' => [
    ['ui-color-change', '{ value: string }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
