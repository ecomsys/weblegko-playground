@php
$c = app(\App\Content\ContentRepository::class)->demo('aspect-ratio')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="16-by-9-media-placeholder"
  :title="$c['examples']['16-by-9-media-placeholder']['title']"
  :description="$c['examples']['16-by-9-media-placeholder']['description'] ?? null"
  :note="$c['examples']['16-by-9-media-placeholder']['note'] ?? null"
>
    <x-slot:preview>
      <div class="max-w-md">
        <x-ui::aspect-ratio ratio="16/9" class="overflow-hidden rounded-lg bg-muted">
          <div class="flex size-full items-center justify-center text-sm text-muted-foreground">16 / 9</div>
        </x-ui::aspect-ratio>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-md">
  <x-ui::aspect-ratio ratio="16/9" class="overflow-hidden rounded-lg bg-muted">
    <div class="flex size-full items-center justify-center text-sm text-muted-foreground">16 / 9</div>
  </x-ui::aspect-ratio>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="square-and-4-by-3-variants"
  :title="$c['examples']['square-and-4-by-3-variants']['title']"
  :description="$c['examples']['square-and-4-by-3-variants']['description'] ?? null"
  :note="$c['examples']['square-and-4-by-3-variants']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid w-full max-w-md gap-4 sm:grid-cols-2">
        <div class="space-y-2">
          <x-ui::aspect-ratio ratio="1/1" class="overflow-hidden rounded-lg border border-border bg-muted">
            <div class="flex size-full items-center justify-center text-sm text-muted-foreground">1 / 1</div>
          </x-ui::aspect-ratio>
          <p class="text-xs text-muted-foreground">Square avatar or thumbnail</p>
        </div>
        <div class="space-y-2">
          <x-ui::aspect-ratio ratio="4/3" class="overflow-hidden rounded-lg border border-border bg-muted">
            <div class="flex size-full items-center justify-center text-sm text-muted-foreground">4 / 3</div>
          </x-ui::aspect-ratio>
          <p class="text-xs text-muted-foreground">Photo preview</p>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid w-full max-w-md gap-4 sm:grid-cols-2">
  <div class="space-y-2">
    <x-ui::aspect-ratio ratio="1/1" class="overflow-hidden rounded-lg border border-border bg-muted">
      <div class="flex size-full items-center justify-center text-sm text-muted-foreground">1 / 1</div>
    </x-ui::aspect-ratio>
    <p class="text-xs text-muted-foreground">Square avatar or thumbnail</p>
  </div>
  <div class="space-y-2">
    <x-ui::aspect-ratio ratio="4/3" class="overflow-hidden rounded-lg border border-border bg-muted">
      <div class="flex size-full items-center justify-center text-sm text-muted-foreground">4 / 3</div>
    </x-ui::aspect-ratio>
    <p class="text-xs text-muted-foreground">Photo preview</p>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="video-embed"
  :title="$c['examples']['video-embed']['title']"
  :description="$c['examples']['video-embed']['description'] ?? null"
  :note="$c['examples']['video-embed']['note'] ?? null"
>
    <x-slot:preview>
      <div class="max-w-md">
        <x-ui::aspect-ratio ratio="16/9" class="overflow-hidden rounded-lg border border-border bg-muted">
          <div class="flex size-full flex-col items-center justify-center gap-1 text-sm text-muted-foreground">
            <x-ui::icon name="box" class="size-6" />
            <span>Video embed area</span>
            <span class="text-xs">16 / 9</span>
          </div>
        </x-ui::aspect-ratio>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-md">
  <x-ui::aspect-ratio ratio="16/9" class="overflow-hidden rounded-lg border border-border bg-muted">
    <div class="flex size-full flex-col items-center justify-center gap-1 text-sm text-muted-foreground">
      <x-ui::icon name="box" class="size-6" />
      <span>Video embed area</span>
      <span class="text-xs">16 / 9</span>
    </div>
  </x-ui::aspect-ratio>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'aspect-ratio',
  'title' => 'x-ui::aspect-ratio',
  'props' => [
    ['ratio', 'string', '16/9'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
