@php
$c = app(\App\Content\ContentRepository::class)->demo('signature-pad');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::signature-pad name="signature" :height="180" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::signature-pad name="signature" :height="180" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'signature-pad',
  'title' => 'x-ui::signature-pad',
  'props' => [
    ['class', 'string', '—'],
    ['name', 'string', 'signature'],
    ['label', 'string', 'Signature'],
    ['description', 'string|null', 'null'],
    ['height', 'int', '200'],
    ['disabled', 'bool', 'false'],
    ['invalid', 'bool', 'false'],
    ['showActions', 'bool', 'true'],
    ['clearLabel', 'string', 'Clear'],
    ['undoLabel', 'string', 'Undo'],
  ],
  'events' => [
    ['ui-signature-change', '{ isEmpty, dataUrl }'],
  ],
  'slots' => [
    ['—'],

  ],
])
</div>
