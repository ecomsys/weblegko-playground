@php
$c = app(\App\Content\ContentRepository::class)->demo('review-summary');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::review-summary :rating="4.6" :count="128" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::review-summary :rating="4.6" :count="128" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="recommended" :title="$c['examples']['recommended']['title']" :description="$c['examples']['recommended']['description'] ?? null" :note="$c['examples']['recommended']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-3xl">
        <x-ui::review-summary :rating="4.8" :count="642" :recommended="94" label="Average from verified buyers" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::review-summary
  :rating="4.8"
  :count="642"
  :recommended="94"
  label="Average from verified buyers"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="compact" :title="$c['examples']['compact']['title']" :description="$c['examples']['compact']['description'] ?? null" :note="$c['examples']['compact']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-md">
        <x-ui::review-summary :rating="3.4" :count="0" :show-stars="false" label="No reviews yet" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::review-summary :rating="3.4" :count="0" :show-stars="false" label="No reviews yet" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'review-summary',
  'title' => 'x-ui::review-summary',
  'props' => [
    ['class', 'string', '—'],
    ['rating', 'int|float', '0'],
    ['count', 'int', '0'],
    ['max', 'int', '5'],
    ['label', 'string', 'Average rating'],
    ['countLabel', 'string', 'reviews'],
    ['recommended', 'int|null', 'null'],
    ['recommendedLabel', 'string', 'of customers recommend this product'],
    ['showStars', 'bool', 'true'],
  ],
  'events' => [],
  'slots' => [
    ['—'],
  ],
])
</div>
