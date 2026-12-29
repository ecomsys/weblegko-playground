@php
$c = app(\App\Content\ContentRepository::class)->demo('date-picker')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-date-picker"
  :title="$c['examples']['basic-date-picker']['title']"
  :description="$c['examples']['basic-date-picker']['description'] ?? null"
  :note="$c['examples']['basic-date-picker']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::date-picker />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::date-picker />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="initial-value-min-and-max"
  :title="$c['examples']['initial-value-min-and-max']['title']"
  :description="$c['examples']['initial-value-min-and-max']['description'] ?? null"
  :note="$c['examples']['initial-value-min-and-max']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-4">
        <x-ui::date-picker value="2026-12-15" />
        <x-ui::date-picker placeholder="Pick a day in December" min="2026-12-10" max="2026-12-28" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::date-picker value="2026-12-15" />

<x-ui::date-picker placeholder="Pick a day in December" min="2026-12-10" max="2026-12-28" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="disabled-and-custom-width"
  :title="$c['examples']['disabled-and-custom-width']['title']"
  :description="$c['examples']['disabled-and-custom-width']['description'] ?? null"
  :note="$c['examples']['disabled-and-custom-width']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-3">
        <x-ui::date-picker disabled placeholder="Disabled date picker" />
        <x-ui::date-picker value="2026-12-24" class="[&_[data-slot=date-picker-trigger]]:w-full" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::date-picker disabled placeholder="Disabled date picker" />

<x-ui::date-picker value="2026-12-24" class="[&_[data-slot=date-picker-trigger]]:w-full" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="inside-a-field-with-a-label"
  :title="$c['examples']['inside-a-field-with-a-label']['title']"
  :description="$c['examples']['inside-a-field-with-a-label']['description'] ?? null"
  :note="$c['examples']['inside-a-field-with-a-label']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::field class="max-w-sm">
        <x-ui::field-label for="demo-date-birthday">Birthday</x-ui::field-label>
        <x-ui::date-picker id="demo-date-birthday" name="birthday" class="[&_[data-slot=date-picker-trigger]]:w-full" />
        <x-ui::field-description>We use it only to personalize your profile.</x-ui::field-description>
      </x-ui::field>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::field class="max-w-sm">
  <x-ui::field-label for="demo-date-birthday">Birthday</x-ui::field-label>
  <x-ui::date-picker id="demo-date-birthday" name="birthday" class="[&_[data-slot=date-picker-trigger]]:w-full" />
  <x-ui::field-description>We use it only to personalize your profile.</x-ui::field-description>
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="reaction-on-change-and-form-submission"
  :title="$c['examples']['reaction-on-change-and-form-submission']['title']"
  :description="$c['examples']['reaction-on-change-and-form-submission']['description'] ?? null"
  :note="$c['examples']['reaction-on-change-and-form-submission']['note'] ?? null"
>
    <x-slot:preview>
      <form class="grid max-w-sm gap-4" x-data="{ date: '', result: 'Not submitted yet.' }" x-on:ui-date-picker-change="date = $event.detail.value" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::date-picker name="appointment" x-on:ui-date-picker-change="date = $event.detail.value" />
        <p class="text-sm text-muted-foreground">Selected: <span class="font-medium text-foreground" x-text="date || '—'">—</span></p>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-4" x-data="{ date: '', result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::date-picker name="appointment" x-on:ui-date-picker-change="date = $event.detail.value" />
  <p class="text-sm text-muted-foreground">Selected: <span class="font-medium text-foreground" x-text="date || '—'">—</span></p>
  <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
  <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="range-selection"
  :title="$c['examples']['range-selection']['title']"
  :description="$c['examples']['range-selection']['description'] ?? null"
  :note="$c['examples']['range-selection']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::date-picker mode="range" placeholder="Pick a date range" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::date-picker mode="range" placeholder="Pick a date range" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="custom-width"
  :title="$c['examples']['custom-width']['title']"
  :description="$c['examples']['custom-width']['description'] ?? null"
  :note="$c['examples']['custom-width']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-col gap-4">
        <x-ui::date-picker value="2026-12-15" class="w-[20rem]" />
        <x-ui::date-picker value="2026-12-15" class="w-[16rem]" />
        <x-ui::date-picker value="2026-12-15" class="w-full" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::date-picker value="2026-12-15" class="w-[20rem]" />

<x-ui::date-picker value="2026-12-15" class="w-[16rem]" />

<x-ui::date-picker value="2026-12-15" class="w-full" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'date-picker',
  'title' => 'x-ui::date-picker',
  'props' => [
    ['class', 'string', '—'],
    ['id', 'string|null', 'null'],
    ['name', 'string|null', 'null'],
    ['value', 'string|null', 'null'],
    ['placeholder', 'string', 'Pick a date'],
    ['min', 'string|null', 'null'],
    ['max', 'string|null', 'null'],
    ['disabled', 'bool', 'false'],
    ['mode', 'string', 'single'],
    ['start', 'string|null', 'null'],
    ['end', 'string|null', 'null'],
    ['locale', 'string|null', 'null'],
  ],
  'events' => [
    ['ui-date-picker-change', '{ value: string }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
