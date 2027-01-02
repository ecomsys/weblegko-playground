@php
$c = app(\App\Content\ContentRepository::class)->demo('before-after-slider');
$photo = function (string $label, string $from, string $to): string {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="900" height="560" viewBox="0 0 900 560"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $from . '"/><stop offset="1" stop-color="' . $to . '"/></linearGradient></defs><rect width="900" height="560" fill="url(#g)"/><circle cx="700" cy="130" r="60" fill="rgba(255,255,255,0.35)"/><path d="M0 480 L250 300 L430 420 L620 240 L900 470 L900 560 L0 560 Z" fill="rgba(0,0,0,0.22)"/><text x="50%" y="46%" dominant-baseline="middle" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="46" font-weight="700">' . $label . '</text></svg>';
    return 'data:image/svg+xml;base64,' . base64_encode($svg);
};
$before = $photo('Original', '#64748b', '#334155');
$after = $photo('Enhanced', '#0ea5e9', '#7c3aed');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic-compare" :title="$c['examples']['basic-compare']['title']" :description="$c['examples']['basic-compare']['description'] ?? null" :note="$c['examples']['basic-compare']['note'] ?? null">
    <x-slot:preview>
      <x-ui::before-after-slider :before="$before" :after="$after" before-alt="Original photo" after-alt="Enhanced photo" class="max-w-2xl" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::before-after-slider
  before="/images/original.jpg"
  after="/images/enhanced.jpg"
  before-alt="Original photo"
  after-alt="Enhanced photo"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="vertical" :title="$c['examples']['vertical']['title']" :description="$c['examples']['vertical']['description'] ?? null" :note="$c['examples']['vertical']['note'] ?? null">
    <x-slot:preview>
      <x-ui::before-after-slider :before="$before" :after="$after" orientation="vertical" :position="40" before-label="Before" after-label="After" class="max-w-2xl" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::before-after-slider
  before="/images/original.jpg"
  after="/images/enhanced.jpg"
  orientation="vertical"
  :position="40"
  before-label="Before"
  after-label="After"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="initial-position" :title="$c['examples']['initial-position']['title']" :description="$c['examples']['initial-position']['description'] ?? null" :note="$c['examples']['initial-position']['note'] ?? null">
    <x-slot:preview>
      <div class="grid max-w-2xl gap-6 sm:grid-cols-2">
        <x-ui::before-after-slider :before="$before" :after="$after" :position="25" before-label="Original" after-label="Edited" />
        <x-ui::before-after-slider :before="$before" :after="$after" :position="75" before-label="Original" after-label="Edited" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::before-after-slider :before="$before" :after="$after" :position="25" before-label="Original" after-label="Edited" />
<x-ui::before-after-slider :before="$before" :after="$after" :position="75" before-label="Original" after-label="Edited" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="event-and-disabled" :title="$c['examples']['event-and-disabled']['title']" :description="$c['examples']['event-and-disabled']['description'] ?? null" :note="$c['examples']['event-and-disabled']['note'] ?? null">
    <x-slot:preview>
      <div class="flex max-w-2xl flex-col gap-4" x-data="{ pos: 50 }" x-on:ui-before-after-change="pos = $event.detail.position">
        <x-ui::before-after-slider :before="$before" :after="$after" before-label="Before" after-label="After" />
        <p class="text-sm text-muted-foreground">Position: <span class="font-medium text-foreground" x-text="pos + '%'">50%</span></p>
        <x-ui::before-after-slider :before="$before" :after="$after" disabled before-label="Disabled" class="mt-2 max-w-md" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ pos: 50 }" x-on:ui-before-after-change="pos = $event.detail.position">
  <x-ui::before-after-slider :before="$before" :after="$after" />
  <p>Position: <span x-text="pos + '%'"></span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'before-after-slider',
  'title' => 'x-ui::before-after-slider',
  'props' => [
    ['class', 'string', '—'],
    ['before', 'string', ''],
    ['after', 'string', ''],
    ['beforeAlt', 'string', 'Before'],
    ['afterAlt', 'string', 'After'],
    ['beforeLabel', 'string|null', 'null'],
    ['afterLabel', 'string|null', 'null'],
    ['position', 'int|float', '50'],
    ['orientation', 'string', 'horizontal'],
    ['disabled', 'bool', 'false'],
    ['label', 'string', 'Before and after comparison'],
  ],
  'events' => [
    ['ui-before-after-change', '{ position: number }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
