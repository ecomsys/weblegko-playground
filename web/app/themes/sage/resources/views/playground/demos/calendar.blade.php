@php
$c = app(\App\Content\ContentRepository::class)->demo('calendar')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-calendar"
  :title="$c['examples']['basic-calendar']['title']"
  :description="$c['examples']['basic-calendar']['description'] ?? null"
  :note="$c['examples']['basic-calendar']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::calendar value="2026-12-15" month="2026-12" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::calendar value="2026-12-15" month="2026-12" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="min-max-and-disabled-dates"
  :title="$c['examples']['min-max-and-disabled-dates']['title']"
  :description="$c['examples']['min-max-and-disabled-dates']['description'] ?? null"
  :note="$c['examples']['min-max-and-disabled-dates']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::calendar
        value="2026-12-15"
        month="2026-12"
        min="2026-12-05"
        max="2026-12-28"
        :disabled="['2026-12-10', '2026-12-11', '2026-12-24']"
      />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::calendar
  value="2026-12-15"
  month="2026-12"
  min="2026-12-05"
  max="2026-12-28"
  :disabled="['2026-12-10', '2026-12-11', '2026-12-24']"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="week-starts-on-monday"
  :title="$c['examples']['week-starts-on-monday']['title']"
  :description="$c['examples']['week-starts-on-monday']['description'] ?? null"
  :note="$c['examples']['week-starts-on-monday']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-6">
        <x-ui::calendar month="2026-12" :week-starts-on="0" :show-outside-days="false" />
        <x-ui::calendar month="2026-12" :week-starts-on="1" :show-outside-days="false" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::calendar month="2026-12" :week-starts-on="0" :show-outside-days="false" />

<x-ui::calendar month="2026-12" :week-starts-on="1" :show-outside-days="false" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="outside-days-hidden"
  :title="$c['examples']['outside-days-hidden']['title']"
  :description="$c['examples']['outside-days-hidden']['description'] ?? null"
  :note="$c['examples']['outside-days-hidden']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-6">
        <x-ui::calendar value="2026-12-15" month="2026-12" />
        <x-ui::calendar value="2026-12-15" month="2026-12" :show-outside-days="false" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::calendar value="2026-12-15" month="2026-12" />

<x-ui::calendar value="2026-12-15" month="2026-12" :show-outside-days="false" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="reaction-on-select-and-form-submission"
  :title="$c['examples']['reaction-on-select-and-form-submission']['title']"
  :description="$c['examples']['reaction-on-select-and-form-submission']['description'] ?? null"
  :note="$c['examples']['reaction-on-select-and-form-submission']['note'] ?? null"
>
    <x-slot:preview>
      <form class="grid max-w-sm gap-4" x-data="{ date: '2026-12-15', result: 'Not submitted yet.' }" x-on:ui-calendar-change="date = $event.detail.value" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::calendar name="date" value="2026-12-15" month="2026-12" min="2026-12-01" max="2026-12-31" x-on:ui-calendar-change="date = $event.detail.value" />
        <p class="text-sm text-muted-foreground">Selected: <span class="font-medium text-foreground" x-text="date">2026-12-15</span></p>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form class="grid max-w-sm gap-4" x-data="{ date: '2026-12-15', result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::calendar name="date" value="2026-12-15" month="2026-12" min="2026-12-01" max="2026-12-31" x-on:ui-calendar-change="date = $event.detail.value" />
  <p class="text-sm text-muted-foreground">Selected: <span class="font-medium text-foreground" x-text="date">2026-12-15</span></p>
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
      <x-ui::calendar mode="range" start="2026-12-05" end="2026-12-10" month="2026-12" />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::calendar mode="range" start="2026-12-05" end="2026-12-10" month="2026-12" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="narrow-container"
  :title="$c['examples']['narrow-container']['title']"
  :description="$c['examples']['narrow-container']['description'] ?? null"
  :note="$c['examples']['narrow-container']['note'] ?? null"
>
    <x-slot:preview>
      <div class="w-56">
        <x-ui::calendar value="2026-12-15" month="2026-12" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="w-56">
  <x-ui::calendar value="2026-12-15" month="2026-12" />
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="wide-container"
  :title="$c['examples']['wide-container']['title']"
  :description="$c['examples']['wide-container']['description'] ?? null"
  :note="$c['examples']['wide-container']['note'] ?? null"
>
    <x-slot:preview>
      <div class="w-full max-w-2xl">
        <x-ui::calendar value="2026-12-15" month="2026-12" class="w-full" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="w-full max-w-2xl">
  <x-ui::calendar value="2026-12-15" month="2026-12" class="w-full" />
</div>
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
      <div class="flex flex-col gap-6">
        <x-ui::calendar value="2026-12-15" month="2026-12" class="w-[20rem]" />
        <x-ui::calendar value="2026-12-15" month="2026-12" class="w-[16rem]" />
        <x-ui::calendar value="2026-12-15" month="2026-12" class="w-full" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::calendar value="2026-12-15" month="2026-12" class="w-[20rem]" />

<x-ui::calendar value="2026-12-15" month="2026-12" class="w-[16rem]" />

<x-ui::calendar value="2026-12-15" month="2026-12" class="w-full" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'calendar',
  'title' => 'x-ui::calendar',
  'props' => [
    ['class', 'string', '—'],
    ['value', 'string|null', 'null'],
    ['month', 'string|null', 'null'],
    ['min', 'string|null', 'null'],
    ['max', 'string|null', 'null'],
    ['disabled', 'array', '[]'],
    ['name', 'string|null', 'null'],
    ['weekStartsOn', 'int', '0'],
    ['showOutsideDays', 'bool', 'true'],
    ['mode', 'string', 'single'],
    ['start', 'string|null', 'null'],
    ['end', 'string|null', 'null'],
    ['locale', 'string|null', 'null'],
  ],
  'events' => [
    ['ui-calendar-change', '{ value: string }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
