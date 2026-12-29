<?php

return [
    'prose' => [
        'p1' => 'Date Time Picker is a component of the <strong>Addons</strong> category. It combines a calendar and time selection in one popup. The value is stored as a local date and time in <code>YYYY-MM-DDTHH:mm</code> format (24-hour clock) and is submitted through a hidden input. The label follows the locale and display format, while the actual value is always unambiguous.',
    ],
    'examples' => [
        'basic-date-time-picker' => [
            'title' => 'Basic date and time selection',
            'description' => 'Open the calendar and choose a day, then pick hours and minutes in the right panel. The value applies immediately and the Done button closes the popup. When the popup opens, focus moves to the selected or first enabled day.',
            'note' => 'The default value is empty. Set <code>value</code> to preselect a date and time. Escape closes the popup and returns focus to the trigger; clicking outside closes it without moving focus back.',
        ],
        'hour-formats' => [
            'title' => '12-hour and 24-hour formats',
            'description' => 'The default is the 24-hour format. Set <code>hour12</code> to show hours 12/01–11 and an AM/PM switch. The internal value and the hidden input always use the 24-hour format.',
            'note' => 'The AM/PM switch changes the hour while keeping the selected hour and minutes. A period button is disabled when no time is available in that period because of <code>min</code>/<code>max</code> or <code>disabledTimes</code>.',
        ],
        'minute-step' => [
            'title' => 'Minute step',
            'description' => 'The <code>minute-step</code> prop limits the minute list to 0, step, 2×step and so on up to 59. For example, step 15 gives 00, 15, 30 and 45.',
            'note' => 'An initial value is not trimmed, but time selection and <code>defaultNow</code> use an available minute that follows the step. The value sent to the server is always in canonical <code>YYYY-MM-DDTHH:mm</code> format.',
        ],
        'min-max-and-disabled' => [
            'title' => 'Min/max and disabled values',
            'description' => '<code>min</code> and <code>max</code> accept a date or a date with time. Dates outside the range are disabled in the calendar, and hours and minutes outside the bounds of the selected day are disabled in the time lists. <code>disabled-dates</code> blocks specific dates and <code>disabled-times</code> blocks <code>HH:mm</code> for every date or <code>YYYY-MM-DDTHH:mm</code> for a specific date.',
            'note' => 'If the current time becomes unavailable when a date is picked, the component selects the nearest available time on that day. If the current minute is unavailable when an hour is picked, it selects the first available minute of that hour.',
        ],
        'disabled-and-invalid' => [
            'title' => 'Disabled and invalid',
            'description' => 'Set <code>disabled</code> to block the trigger and hidden input. The <code>invalid</code> prop enables the error state with <code>aria-invalid=&quot;true&quot;</code> and destructive styles that match Input and Field.',
            'note' => 'Use <code>x-ui::field-error</code> inside <code>x-ui::field invalid</code> for an error message, or pass <code>aria-invalid</code> through Field. The component also shows its own message when a form is submitted with an empty required value.',
        ],
        'localization-and-format' => [
            'title' => 'Localization and display format',
            'description' => 'The <code>locale</code> prop sets the language of month and weekday names and date order. The <code>format</code> prop sets a custom display mask: <code>YYYY</code>, <code>YY</code>, <code>MMMM</code>, <code>MMM</code>, <code>MM</code>, <code>M</code>, <code>DD</code>, <code>D</code>, <code>dddd</code>, <code>ddd</code>, <code>HH</code>, <code>H</code>, <code>hh</code>, <code>h</code>, <code>mm</code>, <code>m</code>, <code>A</code>, <code>a</code>. Text in square brackets is printed literally.',
            'note' => 'The locale affects display only. The actual value stays <code>YYYY-MM-DDTHH:mm</code> in 24-hour format regardless of <code>hour12</code> and <code>format</code>.',
        ],
        'default-now-and-timezone' => [
            'title' => 'Current time, timezone and clearing',
            'description' => '<code>default-now</code> fills the value with the current date and time in <code>timezone</code> (when set) or in the browser timezone. <code>clearable</code> is <code>true</code> by default: a clear button is available on the trigger and in the footer. Set <code>clearable=&quot;false&quot;</code> to disable clearing.',
            'note' => 'The <code>ui-date-time-picker-change</code> event contains <code>value</code> (local value), <code>date</code>, <code>time</code>, <code>timezone</code> and <code>utc</code> (an absolute ISO instant). The timezone is shown next to the Time heading when <code>timezone</code> is set.',
        ],
        'inside-a-form' => [
            'title' => 'Inside a form',
            'description' => 'With <code>name</code> set, the component renders a hidden input with the canonical value, so the selected date and time submit with the form. The <code>required</code> prop checks the value on submit: an empty value blocks submission, focuses the trigger and shows a message.',
            'note' => 'The hidden input is disabled together with the component. The value is local wall time in the configured timezone without an offset; use the <code>utc</code> field in the event for an absolute instant.',
        ],
    ],
    'api' => [
        'x-ui::date-time-picker' => [
            'description' => 'renders a trigger, a combined calendar and time popup and a hidden form input.',
            'props' => [
                'id' => 'Id of the trigger button; connect a Field Label with for.',
                'name' => 'Form field name for the hidden input.',
                'value' => 'Initial local value (YYYY-MM-DD or YYYY-MM-DDTHH:mm).',
                'placeholder' => 'Text shown when no value is selected.',
                'min' => 'Minimum allowed date or date with time (YYYY-MM-DD or YYYY-MM-DDTHH:mm). Without time — 00:00.',
                'max' => 'Maximum allowed date or date with time (YYYY-MM-DD or YYYY-MM-DDTHH:mm). Without time — 23:59.',
                'disabled' => 'Disables the trigger, clearing and the hidden input.',
                'required' => 'Validates that a value is present on form submit.',
                'invalid' => 'Enables the error state and aria-invalid on the trigger.',
                'clearable' => 'Shows clear buttons on the trigger and in the footer.',
                'hour12' => 'Shows the 12-hour format with an AM/PM switch.',
                'minuteStep' => 'Minute list step from 1 to 60.',
                'defaultTime' => 'Default time for a date that is not selected yet (HH:mm).',
                'defaultNow' => 'Fills the initial value with the current time when value is not set.',
                'timezone' => 'IANA timezone for defaultNow, the timezone label and the utc event field.',
                'locale' => 'Locale for month and weekday names and the display format.',
                'format' => 'Display mask (date and time tokens); text in [brackets] is printed literally.',
                'disabledDates' => 'Array of dates (YYYY-MM-DD) that cannot be selected.',
                'disabledTimes' => 'Array of unavailable times: HH:mm for all dates or YYYY-MM-DDTHH:mm for a specific date.',
                'weekStartsOn' => 'First weekday in the calendar: 0 — Sunday, 1 — Monday.',
                'showOutsideDays' => 'Show days from adjacent months in the calendar.',
                'class' => 'Custom Tailwind classes merged with the root and trigger classes; width and max-w classes control the component width.',
            ],
            'events' => [
                'ui-date-time-picker-change' => 'Dispatched when the value changes or is cleared. Contains value, date, time, timezone and utc. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots. The component uses x-ui::calendar internally.',
            ],
            'notes' => '<p>Keyboard: on the trigger, Enter, Space, ArrowDown or ArrowUp open the popup. In the calendar, arrow keys move by day/week, Home/End move to week start/end, PageUp/PageDown change month, Shift+PageUp/PageDown change year, Enter/Space select a day. In the hour and minute lists, ArrowUp/ArrowDown, Home and End move and select a value; Tab moves to the next list. Escape closes the popup and returns focus to the trigger.</p>
      <p class="mt-2">Default value: <code>YYYY-MM-DDTHH:mm</code> in 24-hour format. When no date is selected yet, a time change is remembered as pending and applied when a date is picked. Use <code>x-ui::calendar</code> separately when you need date selection only.</p>',
        ],
    ],
];
