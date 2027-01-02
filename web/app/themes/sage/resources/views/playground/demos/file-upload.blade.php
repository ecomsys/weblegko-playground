@php
$c = app(\App\Content\ContentRepository::class)->demo('file-upload');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::file-upload name="document" label="Choose a document" accept=".pdf,image/*" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::file-upload name="document" label="Choose a document" accept=".pdf,image/*" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'file-upload',
  'title' => 'x-ui::file-upload',
  'props' => [
    ['class', 'string', '—'],
    ['name', 'string', 'file'],
    ['accept', 'string|null', 'null'],
    ['multiple', 'bool', 'false'],
    ['disabled', 'bool', 'false'],
    ['label', 'string', 'Choose a file'],
    ['description', 'string|null', 'null'],
    ['buttonLabel', 'string', 'Upload'],
    ['state', 'string', 'idle'],
    ['progress', 'number', '0'],
    ['files', 'array', '[]'],
  ],
  'events' => [

  ],
  'slots' => [
    ['—'],

  ],
])
</div>
