@php
$c = app(\App\Content\ContentRepository::class)->demo('rating-input');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic-rating-input" :title="$c['examples']['basic-rating-input']['title']" :description="$c['examples']['basic-rating-input']['description'] ?? null" :note="$c['examples']['basic-rating-input']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-3" x-data="{ last: '—' }" x-on:ui-rating-change="last = $event.detail.value || '—'">
        <x-ui::rating-input name="rating" :value="3" label="Your rating" />
        <p class="text-sm text-muted-foreground">Selected rating: <span class="font-medium text-foreground" x-text="last">—</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ last: '—' }" x-on:ui-rating-change="last = $event.detail.value || '—'">
  <x-ui::rating-input name="rating" :value="3" label="Your rating" />
  <p>Selected rating: <span x-text="last">—</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="sizes" :title="$c['examples']['sizes']['title']" :description="$c['examples']['sizes']['description'] ?? null" :note="$c['examples']['sizes']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-6">
        <x-ui::rating-input :value="4" size="sm" label="Small rating" />
        <x-ui::rating-input :value="4" size="default" label="Default rating" />
        <x-ui::rating-input :value="4" size="lg" label="Large rating" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::rating-input :value="4" size="sm" label="Small rating" />
<x-ui::rating-input :value="4" size="default" label="Default rating" />
<x-ui::rating-input :value="4" size="lg" label="Large rating" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="custom-max" :title="$c['examples']['custom-max']['title']" :description="$c['examples']['custom-max']['description'] ?? null" :note="$c['examples']['custom-max']['note'] ?? null">
    <x-slot:preview>
      <x-ui::rating-input name="score" :value="7" :max="10" size="sm" label="Score out of 10" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::rating-input name="score" :value="7" :max="10" size="sm" label="Score out of 10" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="states" :title="$c['examples']['states']['title']" :description="$c['examples']['states']['description'] ?? null" :note="$c['examples']['states']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-3">
        <x-ui::rating-input :value="4" disabled label="Disabled rating" />
        <x-ui::rating-input :value="3" readonly label="Read-only rating" />
        <x-ui::rating-input :value="2" invalid label="Invalid rating" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::rating-input :value="4" disabled label="Disabled rating" />
<x-ui::rating-input :value="3" readonly label="Read-only rating" />
<x-ui::rating-input :value="2" invalid label="Invalid rating" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="inside-a-form" :title="$c['examples']['inside-a-form']['title']" :description="$c['examples']['inside-a-form']['description'] ?? null" :note="$c['examples']['inside-a-form']['note'] ?? null">
    <x-slot:preview>
      <form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::field>
          <x-ui::field-label>Rate this product</x-ui::field-label>
          <x-ui::rating-input name="product_rating" :value="4" label="Product rating" />
          <x-ui::field-description>Your rating is sent in the product_rating field.</x-ui::field-description>
        </x-ui::field>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form x-data="{ result: '' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::field>
    <x-ui::field-label>Rate this product</x-ui::field-label>
    <x-ui::rating-input name="product_rating" :value="4" label="Product rating" />
  </x-ui::field>
  <x-ui::button type="submit" variant="outline">Submit</x-ui::button>
  <p x-text="result"></p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'rating-input',
  'title' => 'x-ui::rating-input',
  'props' => [
    ['class', 'string', '—'],
    ['name', 'string|null', 'null'],
    ['value', 'float', '0'],
    ['max', 'int', '5'],
    ['size', 'string', 'default'],
    ['disabled', 'bool', 'false'],
    ['readonly', 'bool', 'false'],
    ['invalid', 'bool', 'false'],
    ['required', 'bool', 'false'],
    ['allowClear', 'bool', 'true'],
    ['id', 'string|null', 'null'],
    ['label', 'string', 'Rating'],
    ['ariaLabel', 'string|null', 'null'],
  ],
  'events' => [
    ['ui-rating-change', '{ value: number }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
