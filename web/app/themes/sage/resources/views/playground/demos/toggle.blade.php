@php
$c = app(\App\Content\ContentRepository::class)->demo('toggle')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="variants-and-sizes"
  :title="$c['examples']['variants-and-sizes']['title']"
  :description="$c['examples']['variants-and-sizes']['description'] ?? null"
  :note="$c['examples']['variants-and-sizes']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-col gap-4">
        <div class="flex flex-wrap items-center gap-2">
          <x-ui::toggle pressed aria-label="Toggle bold"><x-ui::icon name="bold" /></x-ui::toggle>
          <x-ui::toggle aria-label="Toggle italic"><x-ui::icon name="italic" /></x-ui::toggle>
          <x-ui::toggle variant="outline" aria-label="Toggle underline"><x-ui::icon name="underline" /></x-ui::toggle>
          <x-ui::toggle variant="outline">Outline</x-ui::toggle>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <x-ui::toggle size="sm">Small</x-ui::toggle>
          <x-ui::toggle>Default</x-ui::toggle>
          <x-ui::toggle size="lg">Large</x-ui::toggle>
          <x-ui::toggle size="sm" variant="outline" pressed>Small outline</x-ui::toggle>
          <x-ui::toggle size="lg" variant="outline">Large outline</x-ui::toggle>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle pressed aria-label="Toggle bold"><x-ui::icon name="bold" /></x-ui::toggle>
<x-ui::toggle aria-label="Toggle italic"><x-ui::icon name="italic" /></x-ui::toggle>
<x-ui::toggle variant="outline" aria-label="Toggle underline"><x-ui::icon name="underline" /></x-ui::toggle>
<x-ui::toggle variant="outline">Outline</x-ui::toggle>

<x-ui::toggle size="sm">Small</x-ui::toggle>
<x-ui::toggle>Default</x-ui::toggle>
<x-ui::toggle size="lg">Large</x-ui::toggle>
<x-ui::toggle size="sm" variant="outline" pressed>Small outline</x-ui::toggle>
<x-ui::toggle size="lg" variant="outline">Large outline</x-ui::toggle>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="pressed-and-disabled-states"
  :title="$c['examples']['pressed-and-disabled-states']['title']"
  :description="$c['examples']['pressed-and-disabled-states']['description'] ?? null"
  :note="$c['examples']['pressed-and-disabled-states']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-2">
        <x-ui::toggle pressed>Pressed initially</x-ui::toggle>
        <x-ui::toggle>Not pressed</x-ui::toggle>
        <x-ui::toggle variant="outline" pressed>Outline pressed</x-ui::toggle>
        <x-ui::toggle disabled>Disabled</x-ui::toggle>
        <x-ui::toggle variant="outline" pressed disabled>Disabled pressed</x-ui::toggle>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle pressed>Pressed initially</x-ui::toggle>
<x-ui::toggle>Not pressed</x-ui::toggle>
<x-ui::toggle variant="outline" pressed>Outline pressed</x-ui::toggle>
<x-ui::toggle disabled>Disabled</x-ui::toggle>
<x-ui::toggle variant="outline" pressed disabled>Disabled pressed</x-ui::toggle>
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
      <div class="flex flex-wrap items-center gap-3" x-data="{ active: false, changes: 0 }" x-on:ui-toggle-change="active = $event.detail.pressed; changes++">
        <x-ui::toggle variant="outline" :pressed="false" aria-label="Show notifications">
          <x-ui::icon name="bell" />
          <span x-text="active ? 'Notifications on' : 'Notifications off'">Notifications off</span>
        </x-ui::toggle>
        <span class="text-sm text-muted-foreground">Changes: <span class="font-medium text-foreground" x-text="changes">0</span></span>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex items-center gap-3" x-data="{ active: false, changes: 0 }" x-on:ui-toggle-change="active = $event.detail.pressed; changes++">
  <x-ui::toggle variant="outline" :pressed="false" aria-label="Show notifications">
    <x-ui::icon name="bell" />
    <span x-text="active ? 'Notifications on' : 'Notifications off'">Notifications off</span>
  </x-ui::toggle>
  <span class="text-sm text-muted-foreground">Changes: <span class="font-medium text-foreground" x-text="changes">0</span></span>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="toolbar-composition"
  :title="$c['examples']['toolbar-composition']['title']"
  :description="$c['examples']['toolbar-composition']['description'] ?? null"
  :note="$c['examples']['toolbar-composition']['note'] ?? null"
>
    <x-slot:preview>
      <div role="toolbar" aria-label="Text formatting" class="flex w-fit items-center gap-1 rounded-lg border border-border p-1">
        <x-ui::toggle size="sm" variant="outline" pressed aria-label="Bold"><x-ui::icon name="bold" /></x-ui::toggle>
        <x-ui::toggle size="sm" variant="outline" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::toggle>
        <x-ui::toggle size="sm" variant="outline" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::toggle>
        <div class="mx-1 h-5 w-px bg-border" aria-hidden="true"></div>
        <x-ui::toggle size="sm" variant="outline" pressed aria-label="Align left"><x-ui::icon name="arrow-left" /></x-ui::toggle>
        <x-ui::toggle size="sm" variant="outline" aria-label="Align right"><x-ui::icon name="arrow-right" /></x-ui::toggle>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div role="toolbar" aria-label="Text formatting" class="flex w-fit items-center gap-1 rounded-lg border border-border p-1">
  <x-ui::toggle size="sm" variant="outline" pressed aria-label="Bold"><x-ui::icon name="bold" /></x-ui::toggle>
  <x-ui::toggle size="sm" variant="outline" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::toggle>
  <x-ui::toggle size="sm" variant="outline" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::toggle>
  <div class="mx-1 h-5 w-px bg-border" aria-hidden="true"></div>
  <x-ui::toggle size="sm" variant="outline" pressed aria-label="Align left"><x-ui::icon name="arrow-left" /></x-ui::toggle>
  <x-ui::toggle size="sm" variant="outline" aria-label="Align right"><x-ui::icon name="arrow-right" /></x-ui::toggle>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="custom-classes-and-form-values"
  :title="$c['examples']['custom-classes-and-form-values']['title']"
  :description="$c['examples']['custom-classes-and-form-values']['description'] ?? null"
  :note="$c['examples']['custom-classes-and-form-values']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-4">
        <x-ui::toggle class="rounded-full px-4 data-[state=on]:bg-primary data-[state=on]:text-primary-foreground">Custom pill</x-ui::toggle>
        <form x-data="{ pinned: false }" x-on:ui-toggle-change="pinned = $event.detail.pressed" class="flex items-center gap-2">
          <input type="hidden" name="pinned" :value="pinned ? '1' : '0'" value="0" />
          <x-ui::toggle variant="outline">Pin to top</x-ui::toggle>
          <span class="text-sm text-muted-foreground">hidden input: <code x-text="pinned ? '1' : '0'">0</code></span>
        </form>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::toggle class="rounded-full px-4 data-[state=on]:bg-primary data-[state=on]:text-primary-foreground">Custom pill</x-ui::toggle>

<form x-data="{ pinned: false }" x-on:ui-toggle-change="pinned = $event.detail.pressed" class="flex items-center gap-2">
  <input type="hidden" name="pinned" :value="pinned ? '1' : '0'" value="0" />
  <x-ui::toggle variant="outline">Pin to top</x-ui::toggle>
  <span class="text-sm text-muted-foreground">hidden input: <code x-text="pinned ? '1' : '0'">0</code></span>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'toggle',
  'title' => 'x-ui::toggle',
  'props' => [
    ['class', 'string', '—'],
    ['variant', 'string', 'default'],
    ['size', 'string', 'default'],
    ['pressed', 'bool', 'false'],
    ['disabled', 'bool', 'false'],
    ['type', 'string', 'button'],
  ],
  'events' => [
    ['ui-toggle-change', '{ pressed: boolean }'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
