<?php

return [
    'prose' => [
        'p1' => 'Time Picker is a component of the <strong>Addons</strong> category. It is a standalone time-only component. The value is stored as local time in <code>HH:mm</code> format (24-hour clock) and is submitted through a hidden input. The label follows the locale and <code>hour12</code>, while the actual value is always unambiguous.',
    ],
    'examples' => [
        'basic-time-picker' => [
            'title' => 'Basic time selection',
            'description' => 'Open the popup and choose hours and minutes. The value applies immediately and the Done button closes the popup. When the popup opens, focus moves to the selected hour.',
            'note' => 'The default value is empty. Set <code>value</code> to preselect a time. Escape closes the popup and returns focus to the trigger; clicking outside closes it without moving focus back.',
        ],
        'hour-formats' => [
            'title' => '12-hour and 24-hour formats',
            'description' => 'The default is the 24-hour format. Set <code>hour12</code> to show hours 12/01–11 and an AM/PM switch. The internal value and the hidden input always use the 24-hour format.',
            'note' => 'The AM/PM switch changes the hour while keeping the selected minutes. A period button is disabled when no time is available in that period because of <code>min</code>/<code>max</code> or <code>disabledTimes</code>.',
        ],
        'minute-step' => [
            'title' => 'Minute step',
            'description' => 'The <code>minute-step</code> prop limits the minute list to 0, step, 2×step and so on up to 59. For example, step 15 gives 00, 15, 30 and 45.',
            'note' => 'An initial value is not trimmed. When an hour or minute is selected, the component uses an available minute that follows the step; <code>default-now</code> also rounds the minute down to the step.',
        ],
        'min-max-and-disabled' => [
            'title' => 'Min/max and disabled values',
            'description' => '<code>min</code> and <code>max</code> accept time in <code>HH:mm</code> format. Hours and minutes outside the range are disabled. <code>disabled-times</code> blocks specific <code>HH:mm</code> values.',
            'note' => 'If the current minute is unavailable when an hour is picked, the first available minute of that hour is selected. If the whole hour is unavailable, it is disabled in the list.',
        ],
        'disabled-and-invalid' => [
            'title' => 'Disabled and invalid',
            'description' => 'Set <code>disabled</code> to block the trigger, clearing and the hidden input. The <code>invalid</code> prop enables the error state with <code>aria-invalid=&quot;true&quot;</code> and destructive styles that match Input and Field.',
            'note' => 'Use <code>x-ui::field-error</code> inside <code>x-ui::field invalid</code> for an error message. The component also shows its own message when a form is submitted with an empty required value.',
        ],
        'localization' => [
            'title' => 'Localization',
            'description' => 'The <code>locale</code> prop sets the time display format and AM/PM labels. The popup interface is also localized for Russian and English: Time, Hours, Minutes, Clear, Done.',
            'note' => 'The locale affects display only. The actual value stays <code>HH:mm</code> in 24-hour format regardless of <code>hour12</code> and <code>locale</code>.',
        ],
        'default-now-and-clear' => [
            'title' => 'Current time, timezone and clearing',
            'description' => '<code>default-now</code> fills the value with the current time in <code>timezone</code> (when set) or in the browser timezone. <code>clearable</code> is <code>true</code> by default: a clear button is available on the trigger and in the footer. Set <code>clearable=&quot;false&quot;</code> to disable clearing.',
            'note' => 'The <code>ui-time-picker-change</code> event contains <code>value</code> (local time), <code>hour</code>, <code>minute</code> and <code>timezone</code>. The timezone is shown next to the Time heading when <code>timezone</code> is set; the value itself is not converted between timezones.',
        ],
        'inside-a-form' => [
            'title' => 'Inside a form',
            'description' => 'With <code>name</code> set, the component renders a hidden input with the canonical value, so the selected time submits with the form. The <code>required</code> prop checks the value on submit: an empty value blocks submission, focuses the trigger and shows a message.',
            'note' => 'The hidden input is disabled together with the component. The value is local time in <code>HH:mm</code> format without a timezone or offset.',
        ],
    ],
    'api' => [
        'x-ui::time-picker' => [
            'description' => 'renders a trigger, a time selection popup and a hidden form input.',
            'props' => [
                'id' => 'Id of the trigger button; connect a Field Label with for.',
                'name' => 'Form field name for the hidden input.',
                'value' => 'Initial local time in HH:mm format.',
                'placeholder' => 'Text shown when no value is selected.',
                'min' => 'Minimum allowed time (HH:mm).',
                'max' => 'Maximum allowed time (HH:mm).',
                'disabled' => 'Disables the trigger, clearing and the hidden input.',
                'required' => 'Validates that a value is present on form submit.',
                'invalid' => 'Enables the error state and aria-invalid on the trigger.',
                'clearable' => 'Shows clear buttons on the trigger and in the footer.',
                'hour12' => 'Shows the 12-hour format with an AM/PM switch.',
                'minuteStep' => 'Minute list step from 1 to 60.',
                'defaultNow' => 'Fills the initial value with the current time when value is not set.',
                'timezone' => 'IANA timezone for defaultNow and the timezone label.',
                'locale' => 'Locale for the time display format, AM/PM labels and interface.',
                'disabledTimes' => 'Array of unavailable times in HH:mm format.',
                'class' => 'Custom Tailwind classes merged with the root and trigger classes; width and max-w classes control the component width.',
            ],
            'events' => [
                'ui-time-picker-change' => 'Dispatched when the value changes or is cleared. Contains value, hour, minute and timezone. Bubbles.',
            ],
            'slots' => [
                '—' => 'No slots. The component is standalone and does not use Date Time Picker.',
            ],
            'notes' => '<p>Keyboard: on the trigger, Enter, Space, ArrowDown or ArrowUp open the popup. In the hour and minute lists, arrow keys move and select a value, Home and End move to the start and end of the list; Tab moves to the next list. Escape closes the popup and returns focus to the trigger.</p>
      <p class="mt-2">The value is always stored as <code>HH:mm</code> in 24-hour format. Selection applies immediately, as in Date Time Picker; the Done button closes the popup. Use Time Picker when only time is needed and Date Time Picker when date and time are needed together.</p>',
        ],
    ],
];
