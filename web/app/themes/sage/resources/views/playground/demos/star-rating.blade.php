@php
$c = app(\App\Content\ContentRepository::class)->demo('star-rating');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic-rating" :title="$c['examples']['basic-rating']['title']" :description="$c['examples']['basic-rating']['description'] ?? null" :note="$c['examples']['basic-rating']['note'] ?? null">
    <x-slot:preview>
      <x-ui::star-rating :value="4.5" :show-value="true" :count="128" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::star-rating :value="4.5" :show-value="true" :count="128" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="sizes" :title="$c['examples']['sizes']['title']" :description="$c['examples']['sizes']['description'] ?? null" :note="$c['examples']['sizes']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-6">
        <x-ui::star-rating :value="4" size="sm" :show-value="true" />
        <x-ui::star-rating :value="4" size="default" :show-value="true" />
        <x-ui::star-rating :value="4" size="lg" :show-value="true" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::star-rating :value="4" size="sm" :show-value="true" />
<x-ui::star-rating :value="4" size="default" :show-value="true" />
<x-ui::star-rating :value="4" size="lg" :show-value="true" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="values" :title="$c['examples']['values']['title']" :description="$c['examples']['values']['description'] ?? null" :note="$c['examples']['values']['note'] ?? null">
    <x-slot:preview>
      <div class="flex flex-col gap-3">
        <x-ui::star-rating :value="0" :show-value="true" />
        <x-ui::star-rating :value="2.5" :show-value="true" />
        <x-ui::star-rating :value="3.7" :show-value="true" />
        <x-ui::star-rating :value="5" :show-value="true" />
        <x-ui::star-rating :value="3.5" :allow-half="false" :show-value="true" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::star-rating :value="2.5" :show-value="true" />
<x-ui::star-rating :value="3.7" :show-value="true" />
<x-ui::star-rating :value="5" :show-value="true" />
<x-ui::star-rating :value="3.5" :allow-half="false" :show-value="true" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="custom-label" :title="$c['examples']['custom-label']['title']" :description="$c['examples']['custom-label']['description'] ?? null" :note="$c['examples']['custom-label']['note'] ?? null">
    <x-slot:preview>
      <x-ui::star-rating :value="4.2" :show-value="true" :count="64" label="Average customer rating" size="lg" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::star-rating :value="4.2" :show-value="true" :count="64" label="Average customer rating" size="lg" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'star-rating',
  'title' => 'x-ui::star-rating',
  'props' => [
    ['class', 'string', '—'],
    ['value', 'float', '0'],
    ['max', 'int', '5'],
    ['size', 'string', 'default'],
    ['showValue', 'bool', 'false'],
    ['count', 'int|null', 'null'],
    ['allowHalf', 'bool', 'true'],
    ['label', 'string|null', 'null'],
  ],
  'events' => [],
  'slots' => [
    ['—'],
  ],
])
</div>
