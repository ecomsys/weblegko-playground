@php
$c = app(\App\Content\ContentRepository::class)->demo('dropzone');
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="basic" :title="$c['examples']['basic']['title']" :description="$c['examples']['basic']['description'] ?? null" :note="$c['examples']['basic']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::dropzone accept="image/*,.pdf" :max-files="3" :max-size="2097152" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dropzone accept="image/*,.pdf" :max-files="3" :max-size="2097152" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'dropzone',
  'title' => 'x-ui::dropzone',
  'props' => [
    ['class', 'string', '—'],
    ['name', 'string', 'files[]'],
    ['accept', 'string', ''],
    ['multiple', 'bool', 'true'],
    ['maxFiles', 'int|null', 'null'],
    ['maxSize', 'int|null', 'null'],
    ['disabled', 'bool', 'false'],
    ['label', 'string', 'Drag and drop files here'],
    ['emptyLabel', 'string', 'No files selected.'],
    ['showList', 'bool', 'true'],
  ],
  'events' => [
    ['ui-dropzone-change', '{ files }'],
  ],
  'slots' => [
    ['—'],

  ],
])
</div>
