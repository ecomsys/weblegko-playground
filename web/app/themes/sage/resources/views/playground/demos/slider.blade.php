@php
$c = app(\App\Content\ContentRepository::class)->demo('slider')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="single-slider"
  :title="$c['examples']['single-slider']['title']"
  :description="$c['examples']['single-slider']['description'] ?? null"
  :note="$c['examples']['single-slider']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ volume: 60 }" x-on:ui-slider-change="volume = $event.detail.value">
        <div class="flex items-center justify-between text-sm">
          <span class="font-medium">Volume</span>
          <span class="text-muted-foreground"><span x-text="volume">60</span>%</span>
        </div>
        <x-ui::slider :value="60" :min="0" :max="100" :step="1" aria-label="Volume" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ volume: 60 }" x-on:ui-slider-change="volume = $event.detail.value">
  <div class="flex items-center justify-between text-sm">
    <span class="font-medium">Volume</span>
    <span class="text-muted-foreground"><span x-text="volume">60</span>%</span>
  </div>
  <x-ui::slider :value="60" :min="0" :max="100" :step="1" aria-label="Volume" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="step-and-custom-range"
  :title="$c['examples']['step-and-custom-range']['title']"
  :description="$c['examples']['step-and-custom-range']['description'] ?? null"
  :note="$c['examples']['step-and-custom-range']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ temp: 20 }" x-on:ui-slider-change="temp = $event.detail.value">
        <div class="flex items-center justify-between text-sm">
          <span class="font-medium">Temperature</span>
          <span class="text-muted-foreground"><span x-text="temp">20</span> °C</span>
        </div>
        <x-ui::slider :value="20" :min="-20" :max="120" :step="5" aria-label="Temperature" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ temp: 20 }" x-on:ui-slider-change="temp = $event.detail.value">
  <div class="flex items-center justify-between text-sm">
    <span class="font-medium">Temperature</span>
    <span class="text-muted-foreground"><span x-text="temp">20</span> °C</span>
  </div>
  <x-ui::slider :value="20" :min="-20" :max="120" :step="5" aria-label="Temperature" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="range-slider-with-two-thumbs"
  :title="$c['examples']['range-slider-with-two-thumbs']['title']"
  :description="$c['examples']['range-slider-with-two-thumbs']['description'] ?? null"
  :note="$c['examples']['range-slider-with-two-thumbs']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-md gap-3" x-data="{ price: [200, 800] }" x-on:ui-slider-change="price = $event.detail.value">
        <div class="flex items-center justify-between text-sm">
          <span class="font-medium">Price range</span>
          <span class="text-muted-foreground">$<span x-text="price[0]">200</span> – $<span x-text="price[1]">800</span></span>
        </div>
        <x-ui::slider :value="[200, 800]" :min="0" :max="1000" :step="10" :labels="['Minimum price', 'Maximum price']" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-md gap-3" x-data="{ price: [200, 800] }" x-on:ui-slider-change="price = $event.detail.value">
  <div class="flex items-center justify-between text-sm">
    <span class="font-medium">Price range</span>
    <span class="text-muted-foreground">$<span x-text="price[0]">200</span> – $<span x-text="price[1]">800</span></span>
  </div>
  <x-ui::slider :value="[200, 800]" :min="0" :max="1000" :step="10" :labels="['Minimum price', 'Maximum price']" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="value-labels-above-thumbs"
  :title="$c['examples']['value-labels-above-thumbs']['title']"
  :description="$c['examples']['value-labels-above-thumbs']['description'] ?? null"
  :note="$c['examples']['value-labels-above-thumbs']['note'] ?? null"
>
    <x-slot:preview>
      <div class="max-w-md pt-10" x-data="{ range: [200, 800] }" x-on:ui-slider-change="range = $event.detail.value">
        <div class="relative">
          <div class="pointer-events-none absolute inset-x-0 -top-9 h-6" aria-hidden="true">
            <span class="absolute -translate-x-1/2 rounded-md border border-border bg-background px-1.5 py-0.5 text-xs font-medium shadow-sm" x-bind:style="'left: ' + (range[0] / 1000 * 100) + '%'" x-text="'$' + range[0]">$200</span>
            <span class="absolute -translate-x-1/2 rounded-md border border-border bg-background px-1.5 py-0.5 text-xs font-medium shadow-sm" x-bind:style="'left: ' + (range[1] / 1000 * 100) + '%'" x-text="'$' + range[1]">$800</span>
          </div>
          <x-ui::slider :value="[200, 800]" :min="0" :max="1000" :step="10" :labels="['Minimum price', 'Maximum price']" />
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="max-w-md pt-10" x-data="{ range: [200, 800] }" x-on:ui-slider-change="range = $event.detail.value">
  <div class="relative">
    <div class="pointer-events-none absolute inset-x-0 -top-9 h-6" aria-hidden="true">
      <span class="absolute -translate-x-1/2 rounded-md border border-border bg-background px-1.5 py-0.5 text-xs font-medium shadow-sm" x-bind:style="'left: ' + (range[0] / 1000 * 100) + '%'" x-text="'$' + range[0]">$200</span>
      <span class="absolute -translate-x-1/2 rounded-md border border-border bg-background px-1.5 py-0.5 text-xs font-medium shadow-sm" x-bind:style="'left: ' + (range[1] / 1000 * 100) + '%'" x-text="'$' + range[1]">$800</span>
    </div>
    <x-ui::slider :value="[200, 800]" :min="0" :max="1000" :step="10" :labels="['Minimum price', 'Maximum price']" />
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="programmatic-value-change"
  :title="$c['examples']['programmatic-value-change']['title']"
  :description="$c['examples']['programmatic-value-change']['description'] ?? null"
  :note="$c['examples']['programmatic-value-change']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ value: 50 }" x-on:ui-slider-change="value = $event.detail.value">
        <div x-ref="opacityWrap">
          <x-ui::slider :value="50" aria-label="Opacity" />
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.opacityWrap.querySelector('[data-slot=slider]')).setValue(25)">25%</x-ui::button>
          <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.opacityWrap.querySelector('[data-slot=slider]')).setValue(50)">50%</x-ui::button>
          <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.opacityWrap.querySelector('[data-slot=slider]')).setValue(100)">100%</x-ui::button>
        </div>
        <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="value">50</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ value: 50 }" x-on:ui-slider-change="value = $event.detail.value">
  <div x-ref="opacityWrap">
    <x-ui::slider :value="50" aria-label="Opacity" />
  </div>
  <div class="flex flex-wrap items-center gap-2">
    <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.opacityWrap.querySelector('[data-slot=slider]')).setValue(25)">25%</x-ui::button>
    <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.opacityWrap.querySelector('[data-slot=slider]')).setValue(50)">50%</x-ui::button>
    <x-ui::button variant="outline" size="sm" x-on:click="Alpine.$data($refs.opacityWrap.querySelector('[data-slot=slider]')).setValue(100)">100%</x-ui::button>
  </div>
  <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="value">50</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="disabled"
  :title="$c['examples']['disabled']['title']"
  :description="$c['examples']['disabled']['description'] ?? null"
  :note="$c['examples']['disabled']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::slider :value="40" disabled aria-label="Disabled volume" />
        <x-ui::slider :value="[20, 80]" disabled :labels="['Disabled minimum', 'Disabled maximum']" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::slider :value="40" disabled aria-label="Disabled volume" />
<x-ui::slider :value="[20, 80]" disabled :labels="['Disabled minimum', 'Disabled maximum']" />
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
      <div class="flex items-end gap-10" x-data="{ zoom: 40, bass: [20, 70] }" x-on:ui-slider-change="zoom = Array.isArray($event.detail.value) ? zoom : $event.detail.value">
        <div class="flex flex-col items-center gap-2">
          <x-ui::slider orientation="vertical" :value="40" aria-label="Zoom" />
          <span class="text-xs text-muted-foreground"><span x-text="zoom">40</span>%</span>
        </div>
        <div class="flex flex-col items-center gap-2">
          <x-ui::slider orientation="vertical" :value="[20, 70]" :labels="['Low', 'High']" x-on:ui-slider-change="bass = $event.detail.value" />
          <span class="text-xs text-muted-foreground"><span x-text="bass[0]">20</span>–<span x-text="bass[1]">70</span></span>
        </div>
        <div class="flex flex-col items-center gap-2">
          <x-ui::slider orientation="vertical" :value="30" disabled aria-label="Disabled zoom" />
          <span class="text-xs text-muted-foreground">Disabled</span>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-end gap-10" x-data="{ zoom: 40, bass: [20, 70] }" x-on:ui-slider-change="zoom = Array.isArray($event.detail.value) ? zoom : $event.detail.value">
  <div class="flex flex-col items-center gap-2">
    <x-ui::slider orientation="vertical" :value="40" aria-label="Zoom" />
    <span class="text-xs text-muted-foreground"><span x-text="zoom">40</span>%</span>
  </div>
  <div class="flex flex-col items-center gap-2">
    <x-ui::slider orientation="vertical" :value="[20, 70]" :labels="['Low', 'High']" x-on:ui-slider-change="bass = $event.detail.value" />
    <span class="text-xs text-muted-foreground"><span x-text="bass[0]">20</span>–<span x-text="bass[1]">70</span></span>
  </div>
  <div class="flex flex-col items-center gap-2">
    <x-ui::slider orientation="vertical" :value="30" disabled aria-label="Disabled zoom" />
    <span class="text-xs text-muted-foreground">Disabled</span>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="keyboard-control"
  :title="$c['examples']['keyboard-control']['title']"
  :description="$c['examples']['keyboard-control']['description'] ?? null"
  :note="$c['examples']['keyboard-control']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3" x-data="{ value: 50 }" x-on:ui-slider-change="value = $event.detail.value">
        <x-ui::slider :value="50" :step="5" aria-label="Keyboard volume" />
        <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="value">50</span> · focus a thumb and press an arrow key</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-sm gap-3" x-data="{ value: 50 }" x-on:ui-slider-change="value = $event.detail.value">
  <x-ui::slider :value="50" :step="5" aria-label="Keyboard volume" />
  <p class="text-sm text-muted-foreground">Value: <span class="font-medium text-foreground" x-text="value">50</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="form-submission"
  :title="$c['examples']['form-submission']['title']"
  :description="$c['examples']['form-submission']['description'] ?? null"
  :note="$c['examples']['form-submission']['note'] ?? null"
>
    <x-slot:preview>
      <form class="grid max-w-sm gap-5" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::slider name="volume" :value="60" aria-label="Volume" />
        <x-ui::slider name="range" :value="[20, 80]" :labels="['Minimum', 'Maximum']" />
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-5" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::slider name="volume" :value="60" aria-label="Volume" />
  <x-ui::slider name="range" :value="[20, 80]" :labels="['Minimum', 'Maximum']" />
  <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
  <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'slider',
  'title' => 'x-ui::slider',
  'props' => [
    ['class', 'string', '—'],
    ['value', 'number|array', '0'],
    ['min', 'number', '0'],
    ['max', 'number', '100'],
    ['step', 'number', '1'],
    ['disabled', 'bool', 'false'],
    ['orientation', 'string', 'horizontal'],
    ['name', 'string|null', 'null'],
    ['id', 'string|null', 'null'],
    ['labels', 'string|array|null', 'null'],
    ['aria-label', 'string', '—'],
  ],
  'events' => [
    ['ui-slider-change', '{ value: number|number[], values: number[] }'],
  ],
])
</div>
