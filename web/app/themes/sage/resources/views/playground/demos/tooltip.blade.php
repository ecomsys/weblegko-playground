@php
$c = app(\App\Content\ContentRepository::class)->demo('tooltip')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-tooltip"
  :title="$c['examples']['basic-tooltip']['title']"
  :description="$c['examples']['basic-tooltip']['description'] ?? null"
  :note="$c['examples']['basic-tooltip']['note'] ?? null"
>
    <x-slot:preview>
      <div class="pt-10">
        <x-ui::tooltip>
          <x-ui::tooltip-trigger>Hover or focus me</x-ui::tooltip-trigger>
          <x-ui::tooltip-content>This is a tooltip</x-ui::tooltip-content>
        </x-ui::tooltip>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::tooltip>
  <x-ui::tooltip-trigger>Hover or focus me</x-ui::tooltip-trigger>
  <x-ui::tooltip-content>This is a tooltip</x-ui::tooltip-content>
</x-ui::tooltip>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="tooltip-with-arrow"
  :title="$c['examples']['tooltip-with-arrow']['title']"
  :description="$c['examples']['tooltip-with-arrow']['description'] ?? null"
  :note="$c['examples']['tooltip-with-arrow']['note'] ?? null"
>
    <x-slot:preview>
      <div class="pt-10">
        <x-ui::tooltip>
          <x-ui::tooltip-trigger>Hover or focus me</x-ui::tooltip-trigger>
          <x-ui::tooltip-content arrow>Tooltip with an arrow</x-ui::tooltip-content>
        </x-ui::tooltip>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::tooltip>
  <x-ui::tooltip-trigger>Hover or focus me</x-ui::tooltip-trigger>
  <x-ui::tooltip-content arrow>Tooltip with an arrow</x-ui::tooltip-content>
</x-ui::tooltip>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="four-directions"
  :title="$c['examples']['four-directions']['title']"
  :description="$c['examples']['four-directions']['description'] ?? null"
  :note="$c['examples']['four-directions']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-9 pt-10">
        <div class="flex justify-start">
          <x-ui::tooltip>
            <x-ui::tooltip-trigger>Top</x-ui::tooltip-trigger>
            <x-ui::tooltip-content side="top" arrow>Tooltip on top</x-ui::tooltip-content>
          </x-ui::tooltip>
        </div>
        <div class="flex justify-start">
          <x-ui::tooltip>
            <x-ui::tooltip-trigger>Bottom</x-ui::tooltip-trigger>
            <x-ui::tooltip-content side="bottom" arrow>Tooltip on bottom</x-ui::tooltip-content>
          </x-ui::tooltip>
        </div>
        <div class="flex justify-start">
          <x-ui::tooltip>
            <x-ui::tooltip-trigger>Right</x-ui::tooltip-trigger>
            <x-ui::tooltip-content side="right" arrow>Tooltip on right</x-ui::tooltip-content>
          </x-ui::tooltip>
        </div>
        <div class="flex justify-end">
          <x-ui::tooltip>
            <x-ui::tooltip-trigger>Left</x-ui::tooltip-trigger>
            <x-ui::tooltip-content side="left" arrow>Tooltip on left</x-ui::tooltip-content>
          </x-ui::tooltip>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::tooltip>
  <x-ui::tooltip-trigger>Top</x-ui::tooltip-trigger>
  <x-ui::tooltip-content side="top" arrow>Tooltip on top</x-ui::tooltip-content>
</x-ui::tooltip>

<x-ui::tooltip>
  <x-ui::tooltip-trigger>Bottom</x-ui::tooltip-trigger>
  <x-ui::tooltip-content side="bottom" arrow>Tooltip on bottom</x-ui::tooltip-content>
</x-ui::tooltip>

<x-ui::tooltip>
  <x-ui::tooltip-trigger>Right</x-ui::tooltip-trigger>
  <x-ui::tooltip-content side="right" arrow>Tooltip on right</x-ui::tooltip-content>
</x-ui::tooltip>

<x-ui::tooltip>
  <x-ui::tooltip-trigger>Left</x-ui::tooltip-trigger>
  <x-ui::tooltip-content side="left" arrow>Tooltip on left</x-ui::tooltip-content>
</x-ui::tooltip>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="offset"
  :title="$c['examples']['offset']['title']"
  :description="$c['examples']['offset']['description'] ?? null"
  :note="$c['examples']['offset']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid justify-items-center gap-4 pt-12" x-data="{
        offset: 8,
        cycle() {
          const values = [0, 4, 8, 12, 16];
          this.offset = values[(values.indexOf(this.offset) + 1) % values.length];
          window.dispatchEvent(new CustomEvent('ui-tooltip-refresh'));
        }
      }">
        <x-ui::tooltip>
          <x-ui::tooltip-trigger x-on:click="cycle()">Offset: <span x-text="offset">8</span> px</x-ui::tooltip-trigger>
          <x-ui::tooltip-content arrow x-bind:data-offset="offset">offset: <span x-text="offset">8</span> px</x-ui::tooltip-content>
        </x-ui::tooltip>
        <p class="text-xs text-muted-foreground">Click the trigger to cycle offset 0 → 4 → 8 → 12 → 16.</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid justify-items-center gap-4 pt-12" x-data="{
  offset: 8,
  cycle() {
    const values = [0, 4, 8, 12, 16];
    this.offset = values[(values.indexOf(this.offset) + 1) % values.length];
    window.dispatchEvent(new CustomEvent('ui-tooltip-refresh'));
  }
}">
  <x-ui::tooltip>
    <x-ui::tooltip-trigger x-on:click="cycle()">Offset: <span x-text="offset">8</span> px</x-ui::tooltip-trigger>
    <x-ui::tooltip-content arrow x-bind:data-offset="offset">offset: <span x-text="offset">8</span> px</x-ui::tooltip-content>
  </x-ui::tooltip>
  <p class="text-xs text-muted-foreground">Click the trigger to cycle offset 0 → 4 → 8 → 12 → 16.</p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'tooltip',
  'title' => 'x-ui::tooltip',
  'props' => [
    ['open', 'bool', 'false'],
    ['side', 'string', 'top'],
    ['align', 'string', 'center'],
    ['offset', 'int', '6'],
    ['arrow', 'bool', 'false'],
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
