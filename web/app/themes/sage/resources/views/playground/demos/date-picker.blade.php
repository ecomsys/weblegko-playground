<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Date Picker opens a Calendar in a small popup under a trigger button. It stores the value as an ISO date (<code>YYYY-MM-DD</code>), formats the label for people and renders a hidden input for forms.
  </p>

  <x-playground.example
    title="Basic date picker"
    description="Click the trigger to open the calendar. Pick a day to close the popup and update the label. Escape closes the popup and returns focus to the trigger. When the popup opens, focus moves to the selected or first enabled day."
    note="The trigger has <code>aria-haspopup=&quot;dialog&quot;</code> and <code>aria-expanded</code>; the popup has <code>role=&quot;dialog&quot;</code>. Calendar day buttons use <code>aria-label</code> with the full date.">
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
    title="Initial value, min and max"
    description="Set value to preselect a date. min and max limit selectable dates: days outside the range are disabled, and the previous/next month buttons stop at the boundary months."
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
    title="Disabled and custom width"
    description="Set disabled to block opening. The trigger is disabled and shows the disabled state. Change the width with a class on a wrapper because the trigger has a fixed width."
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
    title="Inside a Field with a label"
    description="Use the id prop to connect a Field Label with the trigger. Field Description sits below and Field Error shows a validation message."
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
    title="Reaction on change and form submission"
    description="Listen to ui-date-picker-change to update your own state. With name set, Date Picker renders a hidden input with the ISO value, so the date submits with a form."
    note="Use <code>value</code> prop for the initial date. To update the date from code, update your state and re-render the component with a new <code>value</code>.">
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

  @include('playground.partials.api', [
    'title' => 'x-ui::date-picker',
    'description' => 'renders a trigger button, a calendar popup and a hidden input with the ISO date.',
    'props' => [
      ['id', 'string|null', 'null', 'Id of the trigger button; connect a label with for.'],
      ['name', 'string|null', 'null', 'Form field name for the hidden input.'],
      ['value', 'string|null', 'null', 'Initial date in YYYY-MM-DD format.'],
      ['placeholder', 'string', 'Pick a date', 'Text shown when no date is selected.'],
      ['min', 'string|null', 'null', 'Minimum selectable date (YYYY-MM-DD).'],
      ['max', 'string|null', 'null', 'Maximum selectable date (YYYY-MM-DD).'],
      ['disabled', 'bool', 'false', 'Disables the trigger.'],
    ],
    'events' => [
      ['ui-date-picker-change', '{ value: string }', 'Dispatched when a date is picked. Bubbles.'],
    ],
    'slots' => [
      ['—', 'No slots. Date Picker wraps x-ui::calendar internally.'],
    ],
    'notes' => '<p>Date Picker uses <code>x-ui::calendar</code> inside the popup. It supports <code>min</code> and <code>max</code>; to disable specific dates, use <code>x-ui::calendar</code> directly with its <code>disabled</code> array. The trigger has a fixed width (<code>w-56</code>); use a wrapper class such as <code>[&amp;_[data-slot=date-picker-trigger]]:w-full</code> to stretch it.</p>
      <p class="mt-2">Keyboard: on the trigger, Enter, Space or Arrow Down open the popup. Inside the calendar, Arrow keys move by day/week, Home/End move to week start/end, PageUp/PageDown change month, Shift+PageUp/PageDown change year, Enter/Space select, Escape closes and returns focus to the trigger.</p>',
  ])
</div>
