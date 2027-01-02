<?php

return [
    'prose' => [
        'p1' => 'Countdown displays the time remaining until a target date or a fixed duration. Use it for sales, launches, registration deadlines, auctions and session expiry. Pass either <code>to</code> (a date string or Unix timestamp) or <code>duration</code> (seconds from now). The component renders days, hours, minutes and seconds, updates every 250 ms on the client, and dispatches <code>ui-countdown-complete</code> when it reaches zero.',
    ],
    'examples' => [
        'basic' => [
            'title' => 'Simple countdown',
            'description' => 'Show days, hours, minutes and seconds for a fixed duration. The value decreases in real time.',
            'note' => 'Use <code>duration</code> when the target is relative to the page load. The server computes the remaining seconds and the client counts down from that value.',
        ],
        'compact' => [
            'title' => 'Compact countdown',
            'description' => 'Hide days and show only hours, minutes and seconds for shorter intervals.',
            'note' => 'Set <code>:show-days="false"</code>. When days are hidden, hours show the full remaining time.',
        ],
        'specific-date' => [
            'title' => 'Countdown to a date and time',
            'description' => 'Pass an absolute date and time with <code>to</code>. The component converts it to a timestamp on the server.',
            'note' => 'Accepted formats are those supported by PHP <code>strtotime</code>, for example <code>2027-12-31 23:59:59</code>, or a Unix timestamp.',
        ],
        'completion' => [
            'title' => 'Completion event',
            'description' => 'Listen to <code>ui-countdown-complete</code> to react when the timer reaches zero.',
            'note' => 'The event carries <code>{ label }</code>. Use it to show a message, refresh data or redirect.',
        ],
        'sale' => [
            'title' => 'Sale or promotion',
            'description' => 'Wrap the countdown in a highlighted container for a time-limited offer.',
            'note' => 'Use <code>size="lg"</code> for emphasis. Styling comes from ordinary Tailwind utilities on the wrapper.',
        ],
        'expired' => [
            'title' => 'Expired state',
            'description' => 'When the target is already in the past, the units are hidden and the expired label is shown.',
            'note' => 'A past date, an invalid date or a zero duration all render the expired state immediately.',
        ],
        'sizes' => [
            'title' => 'Sizes and labels',
            'description' => 'Choose small, default or large numbers, and hide unit labels for a compact display.',
            'note' => 'Use <code>size="sm"</code>, <code>size="default"</code> or <code>size="lg"</code>. Set <code>:show-labels="false"</code> to hide the unit names.',
        ],
        'short-test' => [
            'title' => 'Short 30-second test',
            'description' => 'Run a short countdown to verify that the timer decreases and reaches the expired state.',
            'note' => 'The Restart button remounts the component so the countdown starts again.',
        ],
    ],
    'api' => [
        'x-ui::countdown' => [
            'description' => 'reverse countdown with days, hours, minutes and seconds.',
            'props' => [
                'to' => 'Target date/time as a string accepted by strtotime, or a Unix timestamp. If omitted or invalid, duration or now is used.',
                'duration' => 'Number of seconds from render time. Used when to is not provided. Values of 0 or less render the expired state.',
                'label' => 'Accessible label for the timer. Default: Countdown.',
                'expiredLabel' => 'Text shown when the countdown reaches zero. Default: Time is up.',
                'showDays' => 'Show the days unit. Default: true.',
                'showHours' => 'Show the hours unit. Default: true.',
                'showMinutes' => 'Show the minutes unit. Default: true.',
                'showSeconds' => 'Show the seconds unit. Default: true.',
                'showLabels' => 'Show unit labels under the numbers. Default: true.',
                'size' => 'Number size: sm, default or lg. Default: default.',
                'labels' => 'Override unit labels, for example ["seconds" => "Sec"]. Default: empty.',
                'class' => 'Additional classes merged with Tailwind Merge.',
            ],
            'events' => [
                'ui-countdown-complete' => 'Dispatched when the countdown reaches zero. Payload: { label }.',
            ],
            'slots' => [
                ['—'],
            ],
            'notes' => '<p>The root element is a <code>div</code> with <code>data-slot="countdown"</code>, <code>role="timer"</code> and <code>x-data="uiCountdown(...)"</code>. Each unit is a bordered box with a tabular-nums number and an uppercase label. The expired message uses <code>data-slot="countdown-expired"</code> and <code>role="status"</code>. A screen-reader-only live region announces the expired label.</p>
      <p class="mt-2">Timing: the server computes remaining seconds from <code>to</code> or <code>duration</code>. The client stores the end time as <code>Date.now() + remaining * 1000</code> and updates every 250 ms. On completion the interval is cleared and the event is dispatched once. Intervals are also cleared on <code>pagehide</code> and when the Alpine component is destroyed.</p>
      <p class="mt-2">Edge cases: a past date, an invalid date string or a non-positive duration renders the expired state immediately with no timer. If no units are enabled, the countdown still tracks expiry but shows no numbers. Custom unit labels are merged over the English defaults.</p>',
        ],
    ],
];
