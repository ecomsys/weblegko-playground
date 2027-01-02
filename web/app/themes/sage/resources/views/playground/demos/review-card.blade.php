@php
$c = app(\App\Content\ContentRepository::class)->demo('review-card');
$media = function (string $label, string $from, string $to): string {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $from . '"/><stop offset="1" stop-color="' . $to . '"/></linearGradient></defs><rect width="400" height="400" fill="url(#g)"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="34" font-weight="700">' . $label . '</text></svg>';
    return 'data:image/svg+xml;base64,' . base64_encode($svg);
};
$avatar = $media('AL', '#f59e0b', '#b45309');
$photo1 = $media('Photo 1', '#0ea5e9', '#334155');
$photo2 = $media('Photo 2', '#10b981', '#064e3b');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::review-card name="Jane Doe" :rating="5" title="Great quality and fast delivery" date="Jan 12, 2027" :verified="true" body="The shoe fits perfectly and the outsole grips well on wet trails. The package arrived two days early." :helpful="12" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::review-card
  name="Jane Doe"
  :rating="5"
  title="Great quality and fast delivery"
  date="Jan 12, 2027"
  :verified="true"
  body="The shoe fits perfectly and the outsole grips well on wet trails."
  :helpful="12"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="media" :title="$c['examples']['media']['title']" :description="$c['examples']['media']['description'] ?? null" :note="$c['examples']['media']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::review-card name="Alex Lee" :avatar="$avatar" :rating="4" max="5" title="Good value" date="Jan 8, 2027" body="Comfortable for daily walks. The color is slightly darker than on the photos." :images="[$photo1, $photo2]" :helpful="3" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::review-card
  name="Alex Lee"
  :avatar="$avatarUrl"
  :rating="4"
  title="Good value"
  date="Jan 8, 2027"
  body="Comfortable for daily walks."
  :images="[$photo1, $photo2]"
  :helpful="3"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="rating-only" :title="$c['examples']['rating-only']['title']" :description="$c['examples']['rating-only']['description'] ?? null" :note="$c['examples']['rating-only']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::review-card name="Sam" :rating="3.5" body="The product works as described." />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::review-card name="Sam" :rating="3.5" body="The product works as described." />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'review-card',
  'title' => 'x-ui::review-card',
  'props' => [
    ['class', 'string', '—'],
    ['name', 'string', 'Anonymous'],
    ['avatar', 'string|null', 'null'],
    ['rating', 'int|float', '0'],
    ['max', 'int', '5'],
    ['title', 'string|null', 'null'],
    ['date', 'string|null', 'null'],
    ['verified', 'bool', 'false'],
    ['body', 'string', '—'],
    ['helpful', 'int|null', 'null'],
    ['images', 'array', '[]'],
    ['verifiedLabel', 'string', 'Verified purchase'],
    ['helpfulLabel', 'string', 'Helpful'],
  ],
  'events' => [],
  'slots' => [
    ['—'],
  ],
])
</div>
