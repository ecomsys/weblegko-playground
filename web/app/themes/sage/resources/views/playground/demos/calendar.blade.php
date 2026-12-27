<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Calendar is a month grid with day selection. It supports <code>min</code>/<code>max</code> bounds, a list of disabled dates, a configurable first weekday, optional outside days and full keyboard navigation. It can also submit the selected date through a hidden input.
  </p>

  <x-playground.example
    title="Basic calendar"
    description="Set value to preselect a day and month to open a specific month. The selected day uses the primary color, today has a muted background, and days from the previous and next month are shown muted."
    note="Keyboard: Arrow Left/Right move a day, Arrow Up/Down move a week, Home/End move to the start/end of the week, PageUp/PageDown change month, Shift+PageUp/PageDown change year, Enter/Space select the focused day. Focus never lands on a disabled day.">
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
    title="Min, max and disabled dates"
    description="Days before min and after max are disabled, and the month buttons stop at the boundary months. Use the disabled prop with an array of ISO dates (YYYY-MM-DD) to block specific days."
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
    title="Week starts on Monday"
    description="weekStartsOn sets the first weekday: 0 is Sunday (default), 1 is Monday. The weekday labels and the column positions update together."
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
    title="Outside days hidden"
    description="By default the six-week grid includes days from the adjacent months. Set show-outside-days to false to hide them. Clicking an outside day that is visible selects it and moves the view to that month."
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
    title="Reaction on select and form submission"
    description="Listen to ui-calendar-change to read the chosen ISO date. With name set, Calendar renders a hidden input with the current value, so the date submits with a form."
    note="The grid has <code>data-slot=&quot;calendar-day&quot;</code> buttons with <code>data-day</code>, <code>data-selected</code>, <code>data-today</code>, <code>data-outside</code>, <code>aria-selected</code> and descriptive <code>aria-label</code>.">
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

  @include('playground.partials.api', [
    'title' => 'x-ui::calendar',
    'description' => 'renders a month grid with day selection, bounds and keyboard navigation.',
    'props' => [
      ['value', 'string|null', 'null', 'Selected date (YYYY-MM-DD).'],
      ['month', 'string|null', 'null', 'Month to show (YYYY-MM). Defaults to the month of value, or the current month.'],
      ['min', 'string|null', 'null', 'Minimum selectable date (YYYY-MM-DD).'],
      ['max', 'string|null', 'null', 'Maximum selectable date (YYYY-MM-DD).'],
      ['disabled', 'array', '[]', 'List of ISO dates to disable (YYYY-MM-DD).'],
      ['name', 'string|null', 'null', 'Form field name for the hidden input with the selected value.'],
      ['weekStartsOn', 'int', '0', 'First day of the week: 0 = Sunday, 1 = Monday.'],
      ['showOutsideDays', 'bool', 'true', 'Show days from the previous and next month in the grid.'],
    ],
    'events' => [
      ['ui-calendar-change', '{ value: string }', 'Dispatched when a day is selected. Bubbles.'],
    ],
    'slots' => [
      ['—', 'No slots. Days are rendered by the component.'],
    ],
    'notes' => '<p>The calendar shows one month (six week rows). Day buttons have <code>data-slot=&quot;calendar-day&quot;</code>, <code>data-day</code>, <code>data-selected</code>, <code>data-today</code>, <code>data-outside</code>, <code>aria-selected</code> and <code>aria-label</code>. The caption has <code>aria-live=&quot;polite&quot;</code>. Previous/next month buttons are disabled at the min/max boundary months.</p>
      <p class="mt-2">For a popup with a trigger button, use <code>x-ui::date-picker</code>. The hidden input is rendered only when <code>name</code> is set.</p>',
  ])
</div>
