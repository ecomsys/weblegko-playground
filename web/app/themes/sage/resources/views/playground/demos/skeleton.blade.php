@php
$c = app(\App\Content\ContentRepository::class)->demo('skeleton')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="profile-placeholder"
  :title="$c['examples']['profile-placeholder']['title']"
  :description="$c['examples']['profile-placeholder']['description'] ?? null"
  :note="$c['examples']['profile-placeholder']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex items-center gap-3" aria-busy="true" aria-label="Loading profile">
        <x-ui::skeleton class="size-10 rounded-full" aria-hidden="true" />
        <div class="space-y-2">
          <x-ui::skeleton class="h-4 w-40" aria-hidden="true" />
          <x-ui::skeleton class="h-4 w-28" aria-hidden="true" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center gap-3" aria-busy="true" aria-label="Loading profile">
  <x-ui::skeleton class="size-10 rounded-full" aria-hidden="true" />
  <div class="space-y-2">
    <x-ui::skeleton class="h-4 w-40" aria-hidden="true" />
    <x-ui::skeleton class="h-4 w-28" aria-hidden="true" />
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="card-placeholder"
  :title="$c['examples']['card-placeholder']['title']"
  :description="$c['examples']['card-placeholder']['description'] ?? null"
  :note="$c['examples']['card-placeholder']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::card class="w-full max-w-sm" aria-busy="true" aria-label="Loading project card">
        <x-ui::skeleton class="h-28 w-full rounded-none" aria-hidden="true" />
        <x-ui::card-header>
          <x-ui::skeleton class="h-4 w-32" aria-hidden="true" />
          <x-ui::skeleton class="h-3 w-48" aria-hidden="true" />
        </x-ui::card-header>
        <x-ui::card-content class="space-y-2">
          <x-ui::skeleton class="h-3 w-full" aria-hidden="true" />
          <x-ui::skeleton class="h-3 w-4/5" aria-hidden="true" />
        </x-ui::card-content>
        <x-ui::card-footer class="justify-between" aria-hidden="true">
          <x-ui::skeleton class="h-3 w-20" aria-hidden="true" />
          <x-ui::skeleton class="h-8 w-20 rounded-md" aria-hidden="true" />
        </x-ui::card-footer>
      </x-ui::card>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::card class="w-full max-w-sm" aria-busy="true" aria-label="Loading project card">
  <x-ui::skeleton class="h-28 w-full rounded-none" aria-hidden="true" />
  <x-ui::card-header>
    <x-ui::skeleton class="h-4 w-32" aria-hidden="true" />
    <x-ui::skeleton class="h-3 w-48" aria-hidden="true" />
  </x-ui::card-header>
  <x-ui::card-content class="space-y-2">
    <x-ui::skeleton class="h-3 w-full" aria-hidden="true" />
    <x-ui::skeleton class="h-3 w-4/5" aria-hidden="true" />
  </x-ui::card-content>
  <x-ui::card-footer class="justify-between" aria-hidden="true">
    <x-ui::skeleton class="h-3 w-20" aria-hidden="true" />
    <x-ui::skeleton class="h-8 w-20 rounded-md" aria-hidden="true" />
  </x-ui::card-footer>
</x-ui::card>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="list-placeholder"
  :title="$c['examples']['list-placeholder']['title']"
  :description="$c['examples']['list-placeholder']['description'] ?? null"
  :note="$c['examples']['list-placeholder']['note'] ?? null"
>
    <x-slot:preview>
      <div class="w-full max-w-sm space-y-3" aria-busy="true" aria-label="Loading tasks">
        @foreach (range(1, 4) as $item)
          <div class="flex items-center gap-3 rounded-lg border border-border p-3">
            <x-ui::skeleton class="size-9 rounded-md" aria-hidden="true" />
            <div class="flex-1 space-y-2">
              <x-ui::skeleton class="h-3 w-2/3" aria-hidden="true" />
              <x-ui::skeleton class="h-3 w-1/3" aria-hidden="true" />
            </div>
            <x-ui::skeleton class="h-6 w-12 rounded-full" aria-hidden="true" />
          </div>
        @endforeach
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="w-full max-w-sm space-y-3" aria-busy="true" aria-label="Loading tasks">
  @foreach (range(1, 4) as $item)
    <div class="flex items-center gap-3 rounded-lg border border-border p-3">
      <x-ui::skeleton class="size-9 rounded-md" aria-hidden="true" />
      <div class="flex-1 space-y-2">
        <x-ui::skeleton class="h-3 w-2/3" aria-hidden="true" />
        <x-ui::skeleton class="h-3 w-1/3" aria-hidden="true" />
      </div>
      <x-ui::skeleton class="h-6 w-12 rounded-full" aria-hidden="true" />
    </div>
  @endforeach
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'skeleton',
  'title' => 'x-ui::skeleton',
  'props' => [
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
  ],
])
</div>
