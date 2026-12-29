<?php

return [
    'prose' => [
        'p1' => 'Date Picker opens a Calendar in a small popup under a trigger button. It stores the value as an ISO date (<code>YYYY-MM-DD</code>), formats the label for people and renders a hidden input for forms.',
    ],
    'examples' => [
        'basic-date-picker' => [
            'title' => 'Basic date picker',
            'description' => 'Click the trigger to open the calendar. Pick a day to close the popup and update the label. Escape closes the popup and returns focus to the trigger. When the popup opens, focus moves to the selected or first enabled day.',
            'note' => 'The trigger has <code>aria-haspopup=&quot;dialog&quot;</code> and <code>aria-expanded</code>; the popup has <code>role=&quot;dialog&quot;</code>. Calendar day buttons use <code>aria-label</code> with the full date.',
        ],
        'initial-value-min-and-max' => [
            'title' => 'Initial value, min and max',
            'description' => 'Set value to preselect a date. min and max limit selectable dates: days outside the range are disabled, and the previous/next month buttons stop at the boundary months.',
        ],
        'disabled-and-custom-width' => [
            'title' => 'Disabled and custom width',
            'description' => 'Set disabled to block opening. The trigger is disabled and shows the disabled state. Change the width with a class on a wrapper because the trigger has a fixed width.',
        ],
        'inside-a-field-with-a-label' => [
            'title' => 'Inside a Field with a label',
            'description' => 'Use the id prop to connect a Field Label with the trigger. Field Description sits below and Field Error shows a validation message.',
        ],
        'range-selection' => [
            'title' => 'Range selection',
            'description' => 'Set mode to range to pick a start and end date. The trigger shows the range, and the hidden input stores both dates.',
            'note' => 'In range mode the popup stays open after the first date. It closes after the second date is picked.',
        ],
        'custom-width' => [
            'title' => 'Custom width',
            'description' => 'Pass Tailwind width classes through class to change the default sizes: w-[20rem], w-[16rem], w-full. The trigger can fill the parent width, while the popup stays capped at the calendar maximum width.',
        ],
        'reaction-on-change-and-form-submission' => [
            'title' => 'Reaction on change and form submission',
            'description' => 'Listen to ui-date-picker-change to update your own state. With name set, Date Picker renders a hidden input with the ISO value, so the date submits with a form.',
            'note' => 'Use <code>value</code> prop for the initial date. To update the date from code, update your state and re-render the component with a new <code>value</code>.',
        ],
    ],
    'api' => [
        'x-ui::date-picker' => [
            'description' => 'renders a trigger button, a calendar popup and a hidden input with the ISO date.',
            'props' => [
                'id' => 'Id of the trigger button; connect a label with for.',
                'name' => 'Form field name for the hidden input.',
                'value' => 'Initial date in YYYY-MM-DD format.',
                'placeholder' => 'Text shown when no date is selected.',
                'min' => 'Minimum selectable date (YYYY-MM-DD).',
                'max' => 'Maximum selectable date (YYYY-MM-DD).',
                'disabled' => 'Disables the trigger.',
                'mode' => 'Selection mode: single or range.',
                'start' => 'Range start date (YYYY-MM-DD) in range mode.',
                'end' => 'Range end date (YYYY-MM-DD) in range mode.',
                'locale' => 'Locale for month and weekday names.',
                'class' => 'Custom Tailwind classes. Merged with the Date Picker root classes and forwarded to the trigger and inner Calendar. Width classes (w-*, min-w-*, max-w-*) control the trigger and popover width; a max-width without an explicit width makes the component fill its container up to that maximum.',
            ],
            'events' => [
                'ui-date-picker-change' => 'Dispatched when a date is picked. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots. Date Picker wraps x-ui::calendar internally.',
            ],
            'notes' => '<p>Date Picker uses <code>x-ui::calendar</code> inside the popup. It supports <code>min</code> and <code>max</code>; to disable specific dates, use <code>x-ui::calendar</code> directly with its <code>disabled</code> array. The trigger has a compact default width (<code>w-56</code>) and the popover uses the calendar natural width (<code>w-auto</code>); pass width classes such as <code>w-[280px]</code> or <code>w-full</code> through <code>class</code> to change the trigger width.</p>
      <p class="mt-2">Keyboard: on the trigger, Enter, Space or Arrow Down open the popup. Inside the calendar, Arrow keys move by day/week, Home/End move to week start/end, PageUp/PageDown change month, Shift+PageUp/PageDown change year, Enter/Space select, Escape closes and returns focus to the trigger.</p>',
        ],
    ],
];
