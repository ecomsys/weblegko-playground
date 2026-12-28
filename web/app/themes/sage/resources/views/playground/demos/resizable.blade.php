@php
$c = app(\App\Content\ContentRepository::class)->demo('resizable')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="two-panels-with-a-visible-handle"
  :title="$c['examples']['two-panels-with-a-visible-handle']['title']"
  :description="$c['examples']['two-panels-with-a-visible-handle']['description'] ?? null"
  :note="$c['examples']['two-panels-with-a-visible-handle']['note'] ?? null"
>
    <x-slot:preview>
      <div class="h-48 w-full max-w-md overflow-hidden rounded-lg border border-border">
        <x-ui::resizable-panel-group>
          <x-ui::resizable-panel :default-size="50">
            <div class="flex h-full items-center justify-center p-6 text-sm">One</div>
          </x-ui::resizable-panel>
          <x-ui::resizable-handle with-handle />
          <x-ui::resizable-panel :default-size="50">
            <div class="flex h-full items-center justify-center p-6 text-sm">Two</div>
          </x-ui::resizable-panel>
        </x-ui::resizable-panel-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="h-48 w-full max-w-md overflow-hidden rounded-lg border border-border">
  <x-ui::resizable-panel-group>
    <x-ui::resizable-panel :default-size="50">
      <div class="flex h-full items-center justify-center p-6 text-sm">One</div>
    </x-ui::resizable-panel>
    <x-ui::resizable-handle with-handle />
    <x-ui::resizable-panel :default-size="50">
      <div class="flex h-full items-center justify-center p-6 text-sm">Two</div>
    </x-ui::resizable-panel>
  </x-ui::resizable-panel-group>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="three-panels-with-size-limits"
  :title="$c['examples']['three-panels-with-size-limits']['title']"
  :description="$c['examples']['three-panels-with-size-limits']['description'] ?? null"
  :note="$c['examples']['three-panels-with-size-limits']['note'] ?? null"
>
    <x-slot:preview>
      <div class="h-48 w-full max-w-md overflow-hidden rounded-lg border border-border">
        <x-ui::resizable-panel-group>
          <x-ui::resizable-panel :default-size="30">
            <div class="flex h-full items-center justify-center p-6 text-sm">One</div>
          </x-ui::resizable-panel>
          <x-ui::resizable-handle />
          <x-ui::resizable-panel :default-size="40" :min-size="20" :max-size="60">
            <div class="flex h-full items-center justify-center p-6 text-sm">Two</div>
          </x-ui::resizable-panel>
          <x-ui::resizable-handle />
          <x-ui::resizable-panel :default-size="30">
            <div class="flex h-full items-center justify-center p-6 text-sm">Three</div>
          </x-ui::resizable-panel>
        </x-ui::resizable-panel-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="h-48 w-full max-w-md overflow-hidden rounded-lg border border-border">
  <x-ui::resizable-panel-group>
    <x-ui::resizable-panel :default-size="30">
      <div class="flex h-full items-center justify-center p-6 text-sm">One</div>
    </x-ui::resizable-panel>
    <x-ui::resizable-handle />
    <x-ui::resizable-panel :default-size="40" :min-size="20" :max-size="60">
      <div class="flex h-full items-center justify-center p-6 text-sm">Two</div>
    </x-ui::resizable-panel>
    <x-ui::resizable-handle />
    <x-ui::resizable-panel :default-size="30">
      <div class="flex h-full items-center justify-center p-6 text-sm">Three</div>
    </x-ui::resizable-panel>
  </x-ui::resizable-panel-group>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="vertical-orientation-and-change-event"
  :title="$c['examples']['vertical-orientation-and-change-event']['title']"
  :description="$c['examples']['vertical-orientation-and-change-event']['description'] ?? null"
  :note="$c['examples']['vertical-orientation-and-change-event']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid w-full max-w-md gap-2" x-data="{ sizes: 'not resized yet' }" x-on:ui-resizable-change="sizes = $event.detail.panels.map(n => n.toFixed(1)).join(' / ')">
        <div class="h-56 w-full overflow-hidden rounded-lg border border-border">
          <x-ui::resizable-panel-group orientation="vertical">
            <x-ui::resizable-panel :default-size="50">
              <div class="flex h-full items-center justify-center p-6 text-sm">Top</div>
            </x-ui::resizable-panel>
            <x-ui::resizable-handle with-handle />
            <x-ui::resizable-panel :default-size="50">
              <div class="flex h-full items-center justify-center p-6 text-sm">Bottom</div>
            </x-ui::resizable-panel>
          </x-ui::resizable-panel-group>
        </div>
        <p class="text-xs text-muted-foreground">Panel flex-grow: <span class="font-mono" x-text="sizes"></span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid w-full max-w-md gap-2" x-data="{ sizes: 'not resized yet' }" x-on:ui-resizable-change="sizes = $event.detail.panels.map(n => n.toFixed(1)).join(' / ')">
  <div class="h-56 w-full overflow-hidden rounded-lg border border-border">
    <x-ui::resizable-panel-group orientation="vertical">
      <x-ui::resizable-panel :default-size="50">
        <div class="flex h-full items-center justify-center p-6 text-sm">Top</div>
      </x-ui::resizable-panel>
      <x-ui::resizable-handle with-handle />
      <x-ui::resizable-panel :default-size="50">
        <div class="flex h-full items-center justify-center p-6 text-sm">Bottom</div>
      </x-ui::resizable-panel>
    </x-ui::resizable-panel-group>
  </div>
  <p class="text-xs text-muted-foreground">Panel flex-grow: <span class="font-mono" x-text="sizes"></span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'resizable',
  'title' => 'x-ui::resizable-panel-group',
  'props' => [
    ['orientation', 'string', 'horizontal'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
    ['ui-resizable-change', '{ panels: number[] }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
