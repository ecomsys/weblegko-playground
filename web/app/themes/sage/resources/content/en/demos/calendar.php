<?php

return [
    'prose' => [
        'p1' => 'Calendar is a month grid with day selection. It supports <code>min</code>/<code>max</code> bounds, a list of disabled dates, a configurable first weekday, optional outside days and full keyboard navigation. It can also submit the selected date through a hidden input.',
    ],
    'examples' => [
        'basic-calendar' => [
            'title' => 'Basic calendar',
            'description' => 'Set value to preselect a day and month to open a specific month. The selected day uses the primary color, today has a muted background, and days from the previous and next month are shown muted.',
            'note' => 'Keyboard: Arrow Left/Right move a day, Arrow Up/Down move a week, Home/End move to the start/end of the week, PageUp/PageDown change month, Shift+PageUp/PageDown change year, Enter/Space select the focused day. Focus never lands on a disabled day.',
        ],
        'min-max-and-disabled-dates' => [
            'title' => 'Min, max and disabled dates',
            'description' => 'Days before min and after max are disabled, and the month buttons stop at the boundary months. Use the disabled prop with an array of ISO dates (YYYY-MM-DD) to block specific days.',
        ],
        'week-starts-on-monday' => [
            'title' => 'Week starts on Monday',
            'description' => 'weekStartsOn sets the first weekday: 0 is Sunday (default), 1 is Monday. The weekday labels and the column positions update together.',
        ],
        'outside-days-hidden' => [
            'title' => 'Outside days hidden',
            'description' => 'By default the six-week grid includes days from the adjacent months. Set show-outside-days to false to hide them. Clicking an outside day that is visible selects it and moves the view to that month.',
        ],
        'range-selection' => [
            'title' => 'Range selection',
            'description' => 'Set mode to range and pass start and end to highlight a range. The start and end days use the primary color, and the days between them use a muted background. Selecting in reverse order swaps the bounds automatically.',
            'note' => 'In range mode Calendar dispatches ui-calendar-change with start and end. Selecting again resets the range and starts a new one.',
        ],
        'narrow-container' => [
            'title' => 'Narrow container',
            'description' => 'Calendar fills the available container width but never below its minimum. In a narrow container the grid stays readable and does not cause horizontal overflow.',
        ],
        'wide-container' => [
            'title' => 'Wide container',
            'description' => 'In a wide container Calendar stretches to a sensible maximum and stays centered in the available space. Cells remain square and easy to tap.',
        ],
        'custom-width' => [
            'title' => 'Custom width',
            'description' => 'Pass Tailwind width classes through class to override the default constraints: max-w-[40rem], max-w-sm, w-full. Conflicts resolve through Tailwind Merge and user classes take precedence.',
        ],
        'reaction-on-select-and-form-submission' => [
            'title' => 'Reaction on select and form submission',
            'description' => 'Listen to ui-calendar-change to read the chosen ISO date. With name set, Calendar renders a hidden input with the current value, so the date submits with a form.',
            'note' => 'The grid has <code>data-slot=&quot;calendar-day&quot;</code> buttons with <code>data-day</code>, <code>data-selected</code>, <code>data-today</code>, <code>data-outside</code>, <code>aria-selected</code> and descriptive <code>aria-label</code>.',
        ],
    ],
    'api' => [
        'x-ui::calendar' => [
            'description' => 'renders a month grid with day selection, bounds and keyboard navigation.',
            'props' => [
                'value' => 'Selected date (YYYY-MM-DD).',
                'month' => 'Month to show (YYYY-MM). Defaults to the month of value, or the current month.',
                'min' => 'Minimum selectable date (YYYY-MM-DD).',
                'max' => 'Maximum selectable date (YYYY-MM-DD).',
                'disabled' => 'List of ISO dates to disable (YYYY-MM-DD).',
                'name' => 'Form field name for the hidden input with the selected value.',
                'weekStartsOn' => 'First day of the week: 0 = Sunday, 1 = Monday.',
                'showOutsideDays' => 'Show days from the previous and next month in the grid.',
                'mode' => 'Selection mode: single or range.',
                'start' => 'Range start date (YYYY-MM-DD) in range mode.',
                'end' => 'Range end date (YYYY-MM-DD) in range mode.',
                'locale' => 'Locale for month and weekday names.',
                'class' => 'Custom Tailwind classes merged with the root classes through Tailwind Merge. Overrides the default width constraints (min-w-56, max-w-md, w-full).',
            ],
            'events' => [
                'ui-calendar-change' => 'Dispatched when a day is selected. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots. Days are rendered by the component.',
            ],
            'notes' => '<p>The calendar shows one month (six week rows). Day buttons have <code>data-slot=&quot;calendar-day&quot;</code>, <code>data-day</code>, <code>data-selected</code>, <code>data-today</code>, <code>data-outside</code>, <code>aria-selected</code> and <code>aria-label</code>. The caption has <code>aria-live=&quot;polite&quot;</code>. Previous/next month buttons are disabled at the min/max boundary months. Width stays stable while switching months because day cells use <code>aspect-square min-w-[1.75rem] w-full</code> and the root uses <code>min-w-[12.25rem] max-w-[24rem]</code>.</p>
      <p class="mt-2">For a popup with a trigger button, use <code>x-ui::date-picker</code>. The hidden input is rendered only when <code>name</code> is set.</p>',
        ],
    ],
];
