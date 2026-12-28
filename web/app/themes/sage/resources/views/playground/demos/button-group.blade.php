@php
$c = app(\App\Content\ContentRepository::class)->demo('button-group')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-group"
  :title="$c['examples']['basic-group']['title']"
  :description="$c['examples']['basic-group']['description'] ?? null"
  :note="$c['examples']['basic-group']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-4">
        <x-ui::button-group>
          <x-ui::button variant="outline">Back</x-ui::button>
          <x-ui::button variant="outline">Next</x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group>
          <x-ui::button variant="outline"><x-ui::icon name="arrow-left" /> Back</x-ui::button>
          <x-ui::button variant="outline">Next <x-ui::icon name="arrow-right" /></x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group>
          <x-ui::button><x-ui::icon name="plus" /> New</x-ui::button>
          <x-ui::button variant="outline" size="icon" aria-label="More options"><x-ui::icon name="more-horizontal" /></x-ui::button>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group>
  <x-ui::button variant="outline">Back</x-ui::button>
  <x-ui::button variant="outline">Next</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline"><x-ui::icon name="arrow-left" /> Back</x-ui::button>
  <x-ui::button variant="outline">Next <x-ui::icon name="arrow-right" /></x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button><x-ui::icon name="plus" /> New</x-ui::button>
  <x-ui::button variant="outline" size="icon" aria-label="More options"><x-ui::icon name="more-horizontal" /></x-ui::button>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="sizes"
  :title="$c['examples']['sizes']['title']"
  :description="$c['examples']['sizes']['description'] ?? null"
  :note="$c['examples']['sizes']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-end gap-4">
        <x-ui::button-group>
          <x-ui::button variant="outline" size="xs">Small</x-ui::button>
          <x-ui::button variant="outline" size="xs">Buttons</x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button variant="outline" size="sm">Small</x-ui::button>
          <x-ui::button variant="outline" size="sm">Buttons</x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button variant="outline">Default</x-ui::button>
          <x-ui::button variant="outline">Buttons</x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button variant="outline" size="lg">Large</x-ui::button>
          <x-ui::button variant="outline" size="lg">Buttons</x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button variant="outline" size="icon-sm" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::button>
          <x-ui::button variant="outline" size="icon-sm" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::button>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group>
  <x-ui::button variant="outline" size="xs">Small</x-ui::button>
  <x-ui::button variant="outline" size="xs">Buttons</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline" size="sm">Small</x-ui::button>
  <x-ui::button variant="outline" size="sm">Buttons</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline">Default</x-ui::button>
  <x-ui::button variant="outline">Buttons</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline" size="lg">Large</x-ui::button>
  <x-ui::button variant="outline" size="lg">Buttons</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline" size="icon-sm" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::button>
  <x-ui::button variant="outline" size="icon-sm" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::button>
</x-ui::button-group>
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
        <x-ui::button-group orientation="vertical">
          <x-ui::button variant="outline">Top</x-ui::button>
          <x-ui::button variant="outline">Middle</x-ui::button>
          <x-ui::button variant="outline">Bottom</x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group orientation="vertical">
          <x-ui::button variant="outline" size="icon" aria-label="Zoom in"><x-ui::icon name="plus" /></x-ui::button>
          <x-ui::button variant="outline" size="icon" aria-label="Zoom out"><x-ui::icon name="minus" /></x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group orientation="vertical">
          <x-ui::button variant="outline" size="sm">Save</x-ui::button>
          <x-ui::button-group-separator orientation="horizontal" />
          <x-ui::button variant="outline" size="sm">Delete</x-ui::button>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group orientation="vertical">
  <x-ui::button variant="outline">Top</x-ui::button>
  <x-ui::button variant="outline">Middle</x-ui::button>
  <x-ui::button variant="outline">Bottom</x-ui::button>
</x-ui::button-group>

<x-ui::button-group orientation="vertical">
  <x-ui::button variant="outline" size="icon" aria-label="Zoom in"><x-ui::icon name="plus" /></x-ui::button>
  <x-ui::button variant="outline" size="icon" aria-label="Zoom out"><x-ui::icon name="minus" /></x-ui::button>
</x-ui::button-group>

<x-ui::button-group orientation="vertical">
  <x-ui::button variant="outline" size="sm">Save</x-ui::button>
  <x-ui::button-group-separator orientation="horizontal" />
  <x-ui::button variant="outline" size="sm">Delete</x-ui::button>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="separator-and-text"
  :title="$c['examples']['separator-and-text']['title']"
  :description="$c['examples']['separator-and-text']['description'] ?? null"
  :note="$c['examples']['separator-and-text']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-4">
        <x-ui::button-group>
          <x-ui::button variant="outline">Copy</x-ui::button>
          <x-ui::button-group-separator />
          <x-ui::button variant="outline">Paste</x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group>
          <x-ui::button-group-text>https://</x-ui::button-group-text>
          <x-ui::input placeholder="example.com" aria-label="Website address" />
        </x-ui::button-group>

        <x-ui::button-group>
          <x-ui::input placeholder="Search..." aria-label="Search query" />
          <x-ui::button variant="outline"><x-ui::icon name="search" /> Search</x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group>
          <x-ui::button-group-text href="#example"><x-ui::icon name="calendar" /> Docs</x-ui::button-group-text>
          <x-ui::button variant="outline">Open</x-ui::button>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group>
  <x-ui::button variant="outline">Copy</x-ui::button>
  <x-ui::button-group-separator />
  <x-ui::button variant="outline">Paste</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button-group-text>https://</x-ui::button-group-text>
  <x-ui::input placeholder="example.com" aria-label="Website address" />
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::input placeholder="Search..." aria-label="Search query" />
  <x-ui::button variant="outline"><x-ui::icon name="search" /> Search</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button-group-text href="#example"><x-ui::icon name="calendar" /> Docs</x-ui::button-group-text>
  <x-ui::button variant="outline">Open</x-ui::button>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="with-select-and-nested-groups"
  :title="$c['examples']['with-select-and-nested-groups']['title']"
  :description="$c['examples']['with-select-and-nested-groups']['description'] ?? null"
  :note="$c['examples']['with-select-and-nested-groups']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-start gap-6">
        <x-ui::button-group>
          <x-ui::select name="currency" value="usd" placeholder="Currency">
            <x-ui::select-trigger class="w-32"></x-ui::select-trigger>
            <x-ui::select-content>
              <x-ui::select-item value="usd">USD — US Dollar</x-ui::select-item>
              <x-ui::select-item value="eur">EUR — Euro</x-ui::select-item>
              <x-ui::select-item value="gbp">GBP — Pound Sterling</x-ui::select-item>
            </x-ui::select-content>
          </x-ui::select>
          <x-ui::button variant="outline">Apply</x-ui::button>
        </x-ui::button-group>

        <x-ui::button-group>
          <x-ui::button variant="outline">Undo</x-ui::button>
          <x-ui::button variant="outline">Redo</x-ui::button>
          <x-ui::button-group>
            <x-ui::button variant="outline" size="icon" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::button>
            <x-ui::button variant="outline" size="icon" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::button>
            <x-ui::button variant="outline" size="icon" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::button>
          </x-ui::button-group>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group>
  <x-ui::select name="currency" value="usd" placeholder="Currency">
    <x-ui::select-trigger class="w-32"></x-ui::select-trigger>
    <x-ui::select-content>
      <x-ui::select-item value="usd">USD — US Dollar</x-ui::select-item>
      <x-ui::select-item value="eur">EUR — Euro</x-ui::select-item>
      <x-ui::select-item value="gbp">GBP — Pound Sterling</x-ui::select-item>
    </x-ui::select-content>
  </x-ui::select>
  <x-ui::button variant="outline">Apply</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline">Undo</x-ui::button>
  <x-ui::button variant="outline">Redo</x-ui::button>
  <x-ui::button-group>
    <x-ui::button variant="outline" size="icon" aria-label="Bold"><x-ui::icon name="bold" /></x-ui::button>
    <x-ui::button variant="outline" size="icon" aria-label="Italic"><x-ui::icon name="italic" /></x-ui::button>
    <x-ui::button variant="outline" size="icon" aria-label="Underline"><x-ui::icon name="underline" /></x-ui::button>
  </x-ui::button-group>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="disabled-items"
  :title="$c['examples']['disabled-items']['title']"
  :description="$c['examples']['disabled-items']['description'] ?? null"
  :note="$c['examples']['disabled-items']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-4">
        <x-ui::button-group>
          <x-ui::button variant="outline">Previous</x-ui::button>
          <x-ui::button variant="outline" disabled>Next</x-ui::button>
        </x-ui::button-group>
        <x-ui::button-group>
          <x-ui::button variant="outline" disabled>All</x-ui::button>
          <x-ui::button variant="outline" disabled>Disabled</x-ui::button>
        </x-ui::button-group>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::button-group>
  <x-ui::button variant="outline">Previous</x-ui::button>
  <x-ui::button variant="outline" disabled>Next</x-ui::button>
</x-ui::button-group>

<x-ui::button-group>
  <x-ui::button variant="outline" disabled>All</x-ui::button>
  <x-ui::button variant="outline" disabled>Disabled</x-ui::button>
</x-ui::button-group>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'button-group',
  'title' => 'x-ui::button-group',
  'props' => [
    ['orientation', 'string', 'horizontal'],
    ['class', 'string', '—'],
    ['role, aria-*, data-*, x-*', 'attributes', '—'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
