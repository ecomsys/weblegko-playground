@php
$c = app(\App\Content\ContentRepository::class)->demo('time-picker')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-time-picker"
  :title="$c['examples']['basic-time-picker']['title']"
  :description="$c['examples']['basic-time-picker']['description'] ?? null"
  :note="$c['examples']['basic-time-picker']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-4">
        <x-ui::time-picker />
        <x-ui::time-picker value="14:30" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::time-picker />

<x-ui::time-picker value="14:30" />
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
        <x-ui::time-picker value="14:30" placeholder="24-hour" />
        <x-ui::time-picker value="14:30" :hour12="true" placeholder="12-hour" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::time-picker value="14:30" />

<x-ui::time-picker value="14:30" :hour12="true" />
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
        <x-ui::time-picker value="14:30" :minute-step="15" placeholder="15-minute step" />
        <x-ui::time-picker value="09:05" :minute-step="5" placeholder="5-minute step" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::time-picker value="14:30" :minute-step="15" />

<x-ui::time-picker value="09:05" :minute-step="5" />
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
      <x-ui::time-picker
        value="10:00"
        min="08:00"
        max="18:00"
        :disabled-times="['12:00', '14:30']"
      />
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::time-picker
  value="10:00"
  min="08:00"
  max="18:00"
  :disabled-times="['12:00', '14:30']"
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
        <x-ui::time-picker disabled value="14:30" placeholder="Disabled time picker" />
        <x-ui::time-picker invalid value="14:30" />
        <x-ui::field invalid>
          <x-ui::field-label for="demo-time-invalid">Start time</x-ui::field-label>
          <x-ui::time-picker id="demo-time-invalid" invalid value="14:30" />
          <x-ui::field-error :errors="['Choose a time within the working day.']" />
        </x-ui::field>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::time-picker disabled value="14:30" />

<x-ui::time-picker invalid value="14:30" />

<x-ui::field invalid>
  <x-ui::field-label for="demo-time-invalid">Start time</x-ui::field-label>
  <x-ui::time-picker id="demo-time-invalid" invalid value="14:30" />
  <x-ui::field-error :errors="['Choose a time within the working day.']" />
</x-ui::field>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="localization"
  :title="$c['examples']['localization']['title']"
  :description="$c['examples']['localization']['description'] ?? null"
  :note="$c['examples']['localization']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap gap-4">
        <x-ui::time-picker value="14:30" locale="de-DE" :hour12="true" />
        <x-ui::time-picker value="14:30" locale="ru-RU" />
        <x-ui::time-picker value="14:30" locale="en-US" :hour12="true" />
        <x-ui::time-picker locale="ru-RU" placeholder="Выберите время" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::time-picker value="14:30" locale="de-DE" :hour12="true" />

<x-ui::time-picker value="14:30" locale="ru-RU" />

<x-ui::time-picker value="14:30" locale="en-US" :hour12="true" />

<x-ui::time-picker locale="ru-RU" placeholder="Выберите время" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="default-now-and-clear"
  :title="$c['examples']['default-now-and-clear']['title']"
  :description="$c['examples']['default-now-and-clear']['description'] ?? null"
  :note="$c['examples']['default-now-and-clear']['note'] ?? null"
>
    <x-slot:preview>
      <div class="grid max-w-sm gap-4" x-data="{ last: '—' }" x-on:ui-time-picker-change="last = $event.detail.value || '—'">
        <x-ui::time-picker :default-now="true" timezone="Europe/Moscow" />
        <x-ui::time-picker value="14:30" :clearable="false" placeholder="Not clearable" />
        <p class="text-sm text-muted-foreground">Last change: <span class="font-medium text-foreground" x-text="last">—</span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div x-data="{ last: '—' }" x-on:ui-time-picker-change="last = $event.detail.value || '—'">
  <x-ui::time-picker :default-now="true" timezone="Europe/Moscow" />
  <x-ui::time-picker value="14:30" :clearable="false" />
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
          <x-ui::field-label for="demo-time-start">Start time</x-ui::field-label>
          <x-ui::time-picker id="demo-time-start" name="start_time" required value="14:30" />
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
    <x-ui::field-label for="demo-time-start">Start time</x-ui::field-label>
    <x-ui::time-picker id="demo-time-start" name="start_time" required value="14:30" />
    <x-ui::field-description>Clear the value and submit to see the required validation.</x-ui::field-description>
  </x-ui::field>
  <x-ui::button type="submit" variant="outline" class="w-fit">Submit</x-ui::button>
  <p x-text="result">Not submitted yet.</p>
</form>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'time-picker',
  'title' => 'x-ui::time-picker',
  'props' => [
    ['class', 'string', '—'],
    ['id', 'string|null', 'null'],
    ['name', 'string|null', 'null'],
    ['value', 'string|null', 'null'],
    ['placeholder', 'string', 'Pick time'],
    ['min', 'string|null', 'null'],
    ['max', 'string|null', 'null'],
    ['disabled', 'bool', 'false'],
    ['required', 'bool', 'false'],
    ['invalid', 'bool', 'false'],
    ['clearable', 'bool', 'true'],
    ['hour12', 'bool', 'false'],
    ['minuteStep', 'int', '1'],
    ['defaultNow', 'bool', 'false'],
    ['timezone', 'string|null', 'null'],
    ['locale', 'string|null', 'null'],
    ['disabledTimes', 'array', '[]'],
  ],
  'events' => [
    ['ui-time-picker-change', '{ value: string, hour: number|null, minute: number|null, timezone: string }'],
  ],
  'slots' => [
    ['—'],
  ],
])
</div>
