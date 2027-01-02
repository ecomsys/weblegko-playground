@php
$c = app(\App\Content\ContentRepository::class)->demo('file-preview');
$svg = '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#0ea5e9"/><stop offset="1" stop-color="#334155"/></linearGradient></defs><rect width="400" height="400" fill="url(#g)"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="white" font-family="Arial, sans-serif" font-size="42" font-weight="700">Photo</text></svg>';
$image = 'data:image/svg+xml;base64,' . base64_encode($svg);
$files = [
    ['name' => 'mountain-photo.png', 'type' => 'image/png', 'size' => 245760, 'url' => $image, 'thumbnail' => $image],
    ['name' => 'invoice-2027.pdf', 'type' => 'application/pdf', 'size' => 1536000],
    ['name' => 'source-files.zip', 'type' => 'application/zip', 'size' => 5242880],
    ['name' => 'price-list.csv', 'type' => 'text/csv', 'size' => 20480],
    ['name' => 'preview.mp4', 'type' => 'video/mp4', 'size' => 10485760],
    ['name' => 'soundtrack.mp3', 'type' => 'audio/mpeg', 'size' => 3145728],
    ['name' => 'notes', 'size' => 512],
];
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example id="list" :title="$c['examples']['list']['title']" :description="$c['examples']['list']['description'] ?? null" :note="$c['examples']['list']['note'] ?? null">
    <x-slot:preview>
      <div class="flex max-w-2xl flex-col gap-3"
        x-data="{ last: 'Remove a file to see the event payload.' }"
        x-on:ui-file-remove="last = 'ui-file-remove: ' + JSON.stringify($event.detail)">
        <x-ui::file-preview :files="$files" title="Uploaded files" />
        <p class="rounded-lg border border-border bg-muted/40 p-3 font-mono text-xs break-all text-muted-foreground" x-text="last"></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ last: '' }" x-on:ui-file-remove="last = JSON.stringify($event.detail)">
  <x-ui::file-preview :files="$files" title="Uploaded files" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="grid" :title="$c['examples']['grid']['title']" :description="$c['examples']['grid']['description'] ?? null" :note="$c['examples']['grid']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-4xl">
        <x-ui::file-preview :files="array_slice($files, 0, 4)" layout="grid" title="Media library" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::file-preview :files="$files" layout="grid" title="Media library" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example id="empty" :title="$c['examples']['empty']['title']" :description="$c['examples']['empty']['description'] ?? null" :note="$c['examples']['empty']['note'] ?? null">
    <x-slot:preview>
      <div class="max-w-2xl">
        <x-ui::file-preview :files="[]" title="Attachments" empty-label="No files attached." />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::file-preview :files="[]" title="Attachments" empty-label="No files attached." />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'file-preview',
  'title' => 'x-ui::file-preview',
  'props' => [
    ['class', 'string', '—'],
    ['files', 'array', '[]'],
    ['removable', 'bool', 'true'],
    ['layout', 'string', 'list'],
    ['showSize', 'bool', 'true'],
    ['showType', 'bool', 'true'],
    ['title', 'string|null', 'null'],
    ['emptyLabel', 'string', 'No files.'],
    ['removeLabel', 'string', 'Remove'],
    ['disabled', 'bool', 'false'],
  ],
  'events' => [
    ['ui-file-remove', '{ index, file, remaining }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
