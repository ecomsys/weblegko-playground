@php
$c = app(\App\Content\ContentRepository::class)->demo('popover')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-popover"
  :title="$c['examples']['basic-popover']['title']"
  :description="$c['examples']['basic-popover']['description'] ?? null"
  :note="$c['examples']['basic-popover']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::popover>
        <x-ui::popover-trigger>Open popover</x-ui::popover-trigger>
        <x-ui::popover-content>
          <x-ui::popover-header>
            <x-ui::popover-title>Dimensions</x-ui::popover-title>
            <x-ui::popover-description>Set the dimensions for the layer.</x-ui::popover-description>
          </x-ui::popover-header>
          <div class="grid gap-3">
            <div class="grid gap-1.5">
              <x-ui::label for="demo-popover-width">Width</x-ui::label>
              <x-ui::input id="demo-popover-width" value="100%" />
            </div>
            <div class="grid gap-1.5">
              <x-ui::label for="demo-popover-height">Height</x-ui::label>
              <x-ui::input id="demo-popover-height" value="25px" />
            </div>
          </div>
          <x-ui::button size="sm" x-on:click="hide()">Save dimensions</x-ui::button>
        </x-ui::popover-content>
      </x-ui::popover>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::popover>
  <x-ui::popover-trigger>Open popover</x-ui::popover-trigger>
  <x-ui::popover-content>
    <x-ui::popover-header>
      <x-ui::popover-title>Dimensions</x-ui::popover-title>
      <x-ui::popover-description>Set the dimensions for the layer.</x-ui::popover-description>
    </x-ui::popover-header>
    <div class="grid gap-3">
      <div class="grid gap-1.5">
        <x-ui::label for="demo-popover-width">Width</x-ui::label>
        <x-ui::input id="demo-popover-width" value="100%" />
      </div>
      <div class="grid gap-1.5">
        <x-ui::label for="demo-popover-height">Height</x-ui::label>
        <x-ui::input id="demo-popover-height" value="25px" />
      </div>
    </div>
    <x-ui::button size="sm" x-on:click="hide()">Save dimensions</x-ui::button>
  </x-ui::popover-content>
</x-ui::popover>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="alignment"
  :title="$c['examples']['alignment']['title']"
  :description="$c['examples']['alignment']['description'] ?? null"
  :note="$c['examples']['alignment']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid gap-3">
        <div class="flex justify-start">
          <x-ui::popover>
            <x-ui::popover-trigger>Align start</x-ui::popover-trigger>
            <x-ui::popover-content align="start">
              <x-ui::popover-title>Aligned to start</x-ui::popover-title>
              <x-ui::popover-description>The panel is aligned to the left edge of the trigger.</x-ui::popover-description>
            </x-ui::popover-content>
          </x-ui::popover>
        </div>
        <div class="flex justify-center">
          <x-ui::popover>
            <x-ui::popover-trigger>Align center</x-ui::popover-trigger>
            <x-ui::popover-content align="center">
              <x-ui::popover-title>Aligned to center</x-ui::popover-title>
              <x-ui::popover-description>The panel is centered on the trigger.</x-ui::popover-description>
            </x-ui::popover-content>
          </x-ui::popover>
        </div>
        <div class="flex justify-end">
          <x-ui::popover>
            <x-ui::popover-trigger>Align end</x-ui::popover-trigger>
            <x-ui::popover-content align="end">
              <x-ui::popover-title>Aligned to end</x-ui::popover-title>
              <x-ui::popover-description>The panel is aligned to the right edge of the trigger.</x-ui::popover-description>
            </x-ui::popover-content>
          </x-ui::popover>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-3">
  <div class="flex justify-start">
    <x-ui::popover>
      <x-ui::popover-trigger>Align start</x-ui::popover-trigger>
      <x-ui::popover-content align="start">
        <x-ui::popover-title>Aligned to start</x-ui::popover-title>
        <x-ui::popover-description>The panel is aligned to the left edge of the trigger.</x-ui::popover-description>
      </x-ui::popover-content>
    </x-ui::popover>
  </div>
  <div class="flex justify-center">
    <x-ui::popover>
      <x-ui::popover-trigger>Align center</x-ui::popover-trigger>
      <x-ui::popover-content align="center">
        <x-ui::popover-title>Aligned to center</x-ui::popover-title>
        <x-ui::popover-description>The panel is centered on the trigger.</x-ui::popover-description>
      </x-ui::popover-content>
    </x-ui::popover>
  </div>
  <div class="flex justify-end">
    <x-ui::popover>
      <x-ui::popover-trigger>Align end</x-ui::popover-trigger>
      <x-ui::popover-content align="end">
        <x-ui::popover-title>Aligned to end</x-ui::popover-title>
        <x-ui::popover-description>The panel is aligned to the right edge of the trigger.</x-ui::popover-description>
      </x-ui::popover-content>
    </x-ui::popover>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="opens-above-the-trigger"
  :title="$c['examples']['opens-above-the-trigger']['title']"
  :description="$c['examples']['opens-above-the-trigger']['description'] ?? null"
  :note="$c['examples']['opens-above-the-trigger']['note'] ?? null"
>
    <x-slot:preview>
      <div class="pt-32">
        <x-ui::popover>
          <x-ui::popover-trigger>Open above</x-ui::popover-trigger>
          <x-ui::popover-content side="top">
            <x-ui::popover-title>Opens above</x-ui::popover-title>
            <x-ui::popover-description>This panel is placed above the trigger with the side prop.</x-ui::popover-description>
          </x-ui::popover-content>
        </x-ui::popover>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="pt-32">
  <x-ui::popover>
    <x-ui::popover-trigger>Open above</x-ui::popover-trigger>
    <x-ui::popover-content side="top">
      <x-ui::popover-title>Opens above</x-ui::popover-title>
      <x-ui::popover-description>This panel is placed above the trigger with the side prop.</x-ui::popover-description>
    </x-ui::popover-content>
  </x-ui::popover>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="disabled-trigger"
  :title="$c['examples']['disabled-trigger']['title']"
  :description="$c['examples']['disabled-trigger']['description'] ?? null"
  :note="$c['examples']['disabled-trigger']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::popover>
        <x-ui::popover-trigger disabled>Disabled trigger</x-ui::popover-trigger>
        <x-ui::popover-content>
          <x-ui::popover-title>Disabled</x-ui::popover-title>
          <x-ui::popover-description>The disabled trigger cannot open this popover.</x-ui::popover-description>
        </x-ui::popover-content>
      </x-ui::popover>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::popover>
  <x-ui::popover-trigger disabled>Disabled trigger</x-ui::popover-trigger>
  <x-ui::popover-content>
    <x-ui::popover-title>Disabled</x-ui::popover-title>
    <x-ui::popover-description>The disabled trigger cannot open this popover.</x-ui::popover-description>
  </x-ui::popover-content>
</x-ui::popover>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'popover',
  'title' => 'x-ui::popover',
  'props' => [
    ['class', 'string', '—'],
    ['open', 'bool', 'false'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
