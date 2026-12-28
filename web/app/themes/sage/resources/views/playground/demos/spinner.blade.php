@php
$c = app(\App\Content\ContentRepository::class)->demo('spinner')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="sizes-and-colours"
  :title="$c['examples']['sizes-and-colours']['title']"
  :description="$c['examples']['sizes-and-colours']['description'] ?? null"
  :note="$c['examples']['sizes-and-colours']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex items-center gap-4">
        <x-ui::spinner />
        <x-ui::spinner class="size-6" />
        <x-ui::spinner class="size-8" />
        <x-ui::spinner label="Saving" class="text-muted-foreground" />
        <x-ui::spinner label="Uploading" class="size-6 text-primary" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center gap-4">
  <x-ui::spinner />
  <x-ui::spinner class="size-6" />
  <x-ui::spinner class="size-8" />
  <x-ui::spinner label="Saving" class="text-muted-foreground" />
  <x-ui::spinner label="Uploading" class="size-6 text-primary" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="inside-a-disabled-button-while-submitting"
  :title="$c['examples']['inside-a-disabled-button-while-submitting']['title']"
  :description="$c['examples']['inside-a-disabled-button-while-submitting']['description'] ?? null"
  :note="$c['examples']['inside-a-disabled-button-while-submitting']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-3">
        <x-ui::button disabled aria-busy="true">
          <x-ui::spinner label="Saving" />
          Saving...
        </x-ui::button>
        <x-ui::button variant="outline" disabled aria-busy="true">
          <x-ui::spinner label="Loading" />
          Loading
        </x-ui::button>
        <x-ui::button variant="secondary" disabled aria-busy="true">
          <x-ui::spinner label="Syncing" class="size-3.5" />
          Syncing
        </x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex flex-wrap items-center gap-3">
  <x-ui::button disabled aria-busy="true">
    <x-ui::spinner label="Saving" />
    Saving...
  </x-ui::button>
  <x-ui::button variant="outline" disabled aria-busy="true">
    <x-ui::spinner label="Loading" />
    Loading
  </x-ui::button>
  <x-ui::button variant="secondary" disabled aria-busy="true">
    <x-ui::spinner label="Syncing" class="size-3.5" />
    Syncing
  </x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="page-section-loading-state"
  :title="$c['examples']['page-section-loading-state']['title']"
  :description="$c['examples']['page-section-loading-state']['description'] ?? null"
  :note="$c['examples']['page-section-loading-state']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex w-full max-w-sm flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-border p-8 text-center">
        <x-ui::spinner label="Loading activity" class="size-8 text-muted-foreground" />
        <div class="space-y-1">
          <p class="text-sm font-medium">Loading activity</p>
          <p class="text-sm text-muted-foreground">Fetching recent events...</p>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex w-full max-w-sm flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-border p-8 text-center">
  <x-ui::spinner label="Loading activity" class="size-8 text-muted-foreground" />
  <div class="space-y-1">
    <p class="text-sm font-medium">Loading activity</p>
    <p class="text-sm text-muted-foreground">Fetching recent events...</p>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'spinner',
  'title' => 'x-ui::spinner',
  'props' => [
    ['label', 'string', 'Loading'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
  ],
])
</div>