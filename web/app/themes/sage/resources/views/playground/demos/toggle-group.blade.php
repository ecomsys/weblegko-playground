@php
$c = app(\App\Content\ContentRepository::class)->demo('toggle-group')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="single-selection"
  :title="$c['examples']['single-selection']['title']"
  :description="$c['examples']['single-selection']['description'] ?? null"
  :note="$c['examples']['single-selection']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-6">
        <x-ui::toggle-group type="single" value="center" aria-label="Text alignment">
          <x-ui::toggle-group-item value="left">Left</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="center">Center</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="right">Right</x-ui::toggle-group-item>
        </x-ui::toggle-group>

        <x-ui::toggle-group type="single" variant="outline" size="sm" value="day" aria-label="Period">
          <x-ui::toggle-group-item value="day">Day</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="week">Week</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="month" disabled>Month</x-ui::toggle-group-item>
        </x-ui::toggle-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle-group type="single" value="center" aria-label="Text alignment">
  <x-ui::toggle-group-item value="left">Left</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="center">Center</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="right">Right</x-ui::toggle-group-item>
</x-ui::toggle-group>

<x-ui::toggle-group type="single" variant="outline" size="sm" value="day" aria-label="Period">
  <x-ui::toggle-group-item value="day">Day</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="week">Week</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="month" disabled>Month</x-ui::toggle-group-item>
</x-ui::toggle-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="multiple-selection"
  :title="$c['examples']['multiple-selection']['title']"
  :description="$c['examples']['multiple-selection']['description'] ?? null"
  :note="$c['examples']['multiple-selection']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-4">
        <x-ui::toggle-group type="multiple" variant="outline" aria-label="Formatting">
          <x-ui::toggle-group-item value="bold" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="italic" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="underline" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::toggle-group-item>
        </x-ui::toggle-group>

        <x-ui::toggle-group type="multiple" variant="outline" size="sm" :value="['bold']" aria-label="Quick filters">
          <x-ui::toggle-group-item value="bold" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="italic" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="underline" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::toggle-group-item>
        </x-ui::toggle-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle-group type="multiple" variant="outline" aria-label="Formatting">
  <x-ui::toggle-group-item value="bold" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="italic" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="underline" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::toggle-group-item>
</x-ui::toggle-group>

<x-ui::toggle-group type="multiple" variant="outline" size="sm" :value="['bold']" aria-label="Quick filters">
  <x-ui::toggle-group-item value="bold" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="italic" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="underline" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::toggle-group-item>
</x-ui::toggle-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="sizes-and-variant-inheritance"
  :title="$c['examples']['sizes-and-variant-inheritance']['title']"
  :description="$c['examples']['sizes-and-variant-inheritance']['description'] ?? null"
  :note="$c['examples']['sizes-and-variant-inheritance']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-4">
        <x-ui::toggle-group variant="outline" size="sm" aria-label="Small outline group">
          <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="c">Month</x-ui::toggle-group-item>
        </x-ui::toggle-group>
        <x-ui::toggle-group variant="outline" aria-label="Default outline group">
          <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="c">Month</x-ui::toggle-group-item>
        </x-ui::toggle-group>
        <x-ui::toggle-group variant="outline" size="lg" aria-label="Large outline group">
          <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
        </x-ui::toggle-group>
        <x-ui::toggle-group variant="outline" :spacing="0" aria-label="Joined group">
          <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="c">Month</x-ui::toggle-group-item>
        </x-ui::toggle-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle-group variant="outline" size="sm" aria-label="Small outline group">
  <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="c">Month</x-ui::toggle-group-item>
</x-ui::toggle-group>

<x-ui::toggle-group variant="outline" aria-label="Default outline group">
  <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="c">Month</x-ui::toggle-group-item>
</x-ui::toggle-group>

<x-ui::toggle-group variant="outline" size="lg" aria-label="Large outline group">
  <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
</x-ui::toggle-group>

<x-ui::toggle-group variant="outline" :spacing="0" aria-label="Joined group">
  <x-ui::toggle-group-item value="a">Day</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="b">Week</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="c">Month</x-ui::toggle-group-item>
</x-ui::toggle-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="vertical-orientation"
  :title="$c['examples']['vertical-orientation']['title']"
  :description="$c['examples']['vertical-orientation']['description'] ?? null"
  :note="$c['examples']['vertical-orientation']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-6">
        <x-ui::toggle-group orientation="vertical" variant="outline" aria-label="Alignment">
          <x-ui::toggle-group-item value="left" aria-label="Align left"><x-ui::icon name="arrow-left" /></x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="center" aria-label="Align center"><x-ui::icon name="minus" /></x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="right" aria-label="Align right"><x-ui::icon name="arrow-right" /></x-ui::toggle-group-item>
        </x-ui::toggle-group>

        <x-ui::toggle-group orientation="vertical" variant="outline" :spacing="0" aria-label="View mode">
          <x-ui::toggle-group-item value="list">List</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="grid">Grid</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="board" disabled>Board</x-ui::toggle-group-item>
        </x-ui::toggle-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle-group orientation="vertical" variant="outline" aria-label="Alignment">
  <x-ui::toggle-group-item value="left" aria-label="Align left"><x-ui::icon name="arrow-left" /></x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="center" aria-label="Align center"><x-ui::icon name="minus" /></x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="right" aria-label="Align right"><x-ui::icon name="arrow-right" /></x-ui::toggle-group-item>
</x-ui::toggle-group>

<x-ui::toggle-group orientation="vertical" variant="outline" :spacing="0" aria-label="View mode">
  <x-ui::toggle-group-item value="list">List</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="grid">Grid</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="board" disabled>Board</x-ui::toggle-group-item>
</x-ui::toggle-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="keyboard-navigation"
  :title="$c['examples']['keyboard-navigation']['title']"
  :description="$c['examples']['keyboard-navigation']['description'] ?? null"
  :note="$c['examples']['keyboard-navigation']['note'] ?? null"
>
    <x-slot:preview>
      <div class="space-y-2">
        <x-ui::toggle-group type="single" variant="outline" value="center" aria-label="Keyboard demo">
          <x-ui::toggle-group-item value="left">Left</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="center">Center</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="right" disabled>Right (disabled)</x-ui::toggle-group-item>
        </x-ui::toggle-group>
        <p class="text-sm text-muted-foreground">Click an item, then use the arrow keys, Home and End.</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle-group type="single" variant="outline" value="center" aria-label="Keyboard demo">
  <x-ui::toggle-group-item value="left">Left</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="center">Center</x-ui::toggle-group-item>
  <x-ui::toggle-group-item value="right" disabled>Right (disabled)</x-ui::toggle-group-item>
</x-ui::toggle-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="reaction-on-change"
  :title="$c['examples']['reaction-on-change']['title']"
  :description="$c['examples']['reaction-on-change']['description'] ?? null"
  :note="$c['examples']['reaction-on-change']['note'] ?? null"
>
    <x-slot:preview>
      <div class="space-y-3" x-data="{ selected: ['bold'], count: 0 }" x-on:ui-toggle-group-change="selected = $event.detail.value; count++">
        <x-ui::toggle-group type="multiple" variant="outline" :value="['bold']" aria-label="Reaction demo">
          <x-ui::toggle-group-item value="bold">Bold</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="italic">Italic</x-ui::toggle-group-item>
          <x-ui::toggle-group-item value="underline">Underline</x-ui::toggle-group-item>
        </x-ui::toggle-group>
        <p class="text-sm text-muted-foreground">
          Value: <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs" x-text="JSON.stringify(selected)">["bold"]</code>
          <span class="ml-2">Changes: <span class="font-medium text-foreground" x-text="count">0</span></span>
        </p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="space-y-3" x-data="{ selected: ['bold'], count: 0 }" x-on:ui-toggle-group-change="selected = $event.detail.value; count++">
  <x-ui::toggle-group type="multiple" variant="outline" :value="['bold']" aria-label="Reaction demo">
    <x-ui::toggle-group-item value="bold">Bold</x-ui::toggle-group-item>
    <x-ui::toggle-group-item value="italic">Italic</x-ui::toggle-group-item>
    <x-ui::toggle-group-item value="underline">Underline</x-ui::toggle-group-item>
  </x-ui::toggle-group>
  <p class="text-sm text-muted-foreground">
    Value: <code x-text="JSON.stringify(selected)">["bold"]</code>
    <span class="ml-2">Changes: <span class="font-medium text-foreground" x-text="count">0</span></span>
  </p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'toggle-group',
  'title' => 'x-ui::toggle-group',
  'props' => [
    ['class', 'string', '—'],
    ['type', 'string', 'single'],
    ['value', 'string|array|null', 'null'],
    ['orientation', 'string', 'horizontal'],
    ['variant', 'string', 'default'],
    ['size', 'string', 'default'],
    ['spacing', 'int', '2'],
  ],
  'events' => [
    ['ui-toggle-group-change', '{ value: string[], type: string }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
