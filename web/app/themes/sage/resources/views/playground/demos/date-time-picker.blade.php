@php
$c = app(\App\Content\ContentRepository::class)->demo('date-time-picker')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-date-time-picker"
  :title="$c['examples']['basic-date-time-picker']['title']"
  :description="$c['examples']['basic-date-time-picker']['description'] ?? null"
  :note="$c['examples']['basic-date-time-picker']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-4">
        <x-ui::date-time-picker />
        <x-ui::date-time-picker value="2026-12-29T14:30" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::date-time-picker />

<x-ui::date-time-picker value="2026-12-29T14:30" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="hour-formats"
  :title="$c['examples']['hour-formats']['title']"
  :description="$c['examples']['hour-formats']['description'] ?? null"
  :note="$c['examples']['hour-formats']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-4">
        <x-ui::date-time-picker value="2026-12-29T14:30" placeholder="24-hour" />
        <x-ui::date-time-picker value="2026-12-29T14:30" :hour12="true" placeholder="12-hour" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::date-time-picker value="2026-12-29T14:30" />

<x-ui::date-time-picker value="2026-12-29T14:30" :hour12="true" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="minute-step"
  :title="$c['examples']['minute-step']['title']"
  :description="$c['examples']['minute-step']['description'] ?? null"
  :note="$c['examples']['minute-step']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-4">
        <x-ui::date-time-picker value="2026-12-29T14:30" :minute-step="15" placeholder="15-minute step" />
        <x-ui::date-time-picker value="2026-12-29T09:05" :minute-step="5" placeholder="5-minute step" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::date-time-picker value="2026-12-29T14:30" :minute-step="15" />

<x-ui::date-time-picker value="2026-12-29T09:05" :minute-step="5" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="min-max-and-disabled"
  :title="$c['examples']['min-max-and-disabled']['title']"
  :description="$c['examples']['min-max-and-disabled']['description'] ?? null"
  :note="$c['examples']['min-max-and-disabled']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::date-time-picker
        value="2026-12-15T10:00"
        min="2026-12-10T08:00"
        max="2026-12-28T18:00"
        :disabled-dates="['2026-12-24', '2026-12-31']"
        :disabled-times="['12:00', '2026-12-15T14:30']"
      />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::date-time-picker
  value="2026-12-15T10:00"
  min="2026-12-10T08:00"
  max="2026-12-28T18:00"
  :disabled-dates="['2026-12-24', '2026-12-31']"
  :disabled-times="['12:00', '2026-12-15T14:30']"
/>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="disabled-and-invalid"
  :title="$c['examples']['disabled-and-invalid']['title']"
  :description="$c['examples']['disabled-and-invalid']['description'] ?? null"
  :note="$c['examples']['disabled-and-invalid']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-5">
        <x-ui::date-time-picker disabled value="2026-12-29T14:30" placeholder="Disabled date time picker" />
        <x-ui::date-time-picker invalid value="2026-12-29T14:30" aria-label="Invalid date time picker" />
        <x-ui::field invalid>
          <x-ui::field-label for="demo-datetime-invalid">Start time</x-ui::field-label>
          <x-ui::date-time-picker id="demo-datetime-invalid" invalid value="2026-12-29T14:30" />
          <x-ui::field-error :errors="['Choose a time within the working day.']" />
        </x-ui::field>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::date-time-picker disabled value="2026-12-29T14:30" />

<x-ui::date-time-picker invalid value="2026-12-29T14:30" />

<x-ui::field invalid>
  <x-ui::field-label for="demo-datetime-invalid">Start time</x-ui::field-label>
  <x-ui::date-time-picker id="demo-datetime-invalid" invalid value="2026-12-29T14:30" />
  <x-ui::field-error :errors="['Choose a time within the working day.']" />
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="localization-and-format"
  :title="$c['examples']['localization-and-format']['title']"
  :description="$c['examples']['localization-and-format']['description'] ?? null"
  :note="$c['examples']['localization-and-format']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-4">
        <x-ui::date-time-picker value="2026-12-24T18:30" locale="de-DE" :hour12="true" />
        <x-ui::date-time-picker value="2026-12-24T18:30" locale="ru-RU" placeholder="Выберите дату и время" />
        <x-ui::date-time-picker value="2026-12-24T18:30" format="DD.MM.YYYY HH:mm" />
        <x-ui::date-time-picker value="2026-12-24T18:30" :hour12="true" format="MMM D, YYYY [at] h:mm A" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::date-time-picker value="2026-12-24T18:30" locale="de-DE" :hour12="true" />

<x-ui::date-time-picker value="2026-12-24T18:30" locale="ru-RU" />

<x-ui::date-time-picker value="2026-12-24T18:30" format="DD.MM.YYYY HH:mm" />

<x-ui::date-time-picker value="2026-12-24T18:30" :hour12="true" format="MMM D, YYYY [at] h:mm A" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="default-now-and-timezone"
  :title="$c['examples']['default-now-and-timezone']['title']"
  :description="$c['examples']['default-now-and-timezone']['description'] ?? null"
  :note="$c['examples']['default-now-and-timezone']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-4" x-data="{ last: '—' }" x-on:ui-date-time-picker-change="last = $event.detail.value || '—'">
        <x-ui::date-time-picker :default-now="true" timezone="Europe/Moscow" />
        <x-ui::date-time-picker value="2026-12-29T14:30" :clearable="false" placeholder="Not clearable" />
        <p class="text-sm text-muted-foreground">Last change: <span class="font-medium text-foreground" x-text="last">—</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ last: '—' }" x-on:ui-date-time-picker-change="last = $event.detail.value || '—'">
  <x-ui::date-time-picker :default-now="true" timezone="Europe/Moscow" />
  <x-ui::date-time-picker value="2026-12-29T14:30" :clearable="false" />
  <p>Last change: <span x-text="last">—</span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="inside-a-form"
  :title="$c['examples']['inside-a-form']['title']"
  :description="$c['examples']['inside-a-form']['description'] ?? null"
  :note="$c['examples']['inside-a-form']['note'] ?? null"
>
    <x-slot:preview>
      <form class="grid max-w-sm gap-4" x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
        <x-ui::field>
          <x-ui::field-label for="demo-datetime-meeting">Meeting</x-ui::field-label>
          <x-ui::date-time-picker id="demo-datetime-meeting" name="meeting_at" required value="2026-12-29T14:30" />
          <x-ui::field-description>Clear the value and submit to see the required validation.</x-ui::field-description>
        </x-ui::field>
        <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
        <p class="text-sm text-muted-foreground" x-text="result">Not submitted yet.</p>
      </form>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<form x-data="{ result: 'Not submitted yet.' }" x-on:submit.prevent="result = [...new FormData($event.target).entries()].map(([k, v]) => k + '=' + v).join(', ')">
  <x-ui::field>
    <x-ui::field-label for="demo-datetime-meeting">Meeting</x-ui::field-label>
    <x-ui::date-time-picker id="demo-datetime-meeting" name="meeting_at" required value="2026-12-29T14:30" />
    <x-ui::field-description>Clear the value and submit to see the required validation.</x-ui::field-description>
  </x-ui::field>
  <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
  <p x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'date-time-picker',
  'title' => 'x-ui::date-time-picker',
  'props' => [
    ['class', 'string', '—'],
    ['id', 'string|null', 'null'],
    ['name', 'string|null', 'null'],
    ['value', 'string|null', 'null'],
    ['placeholder', 'string', 'Pick date and time'],
    ['min', 'string|null', 'null'],
    ['max', 'string|null', 'null'],
    ['disabled', 'bool', 'false'],
    ['required', 'bool', 'false'],
    ['invalid', 'bool', 'false'],
    ['clearable', 'bool', 'true'],
    ['hour12', 'bool', 'false'],
    ['minuteStep', 'int', '1'],
    ['defaultTime', 'string|null', "'00:00'"],
    ['defaultNow', 'bool', 'false'],
    ['timezone', 'string|null', 'null'],
    ['locale', 'string|null', 'null'],
    ['format', 'string|null', 'null'],
    ['disabledDates', 'array', '[]'],
    ['disabledTimes', 'array', '[]'],
    ['weekStartsOn', 'int', '0'],
    ['showOutsideDays', 'bool', 'true'],
  ],
  'events' => [
    ['ui-date-time-picker-change', '{ value: string, date: string, time: string, timezone: string, utc: string }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
