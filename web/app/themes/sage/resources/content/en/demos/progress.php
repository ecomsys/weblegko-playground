<?php

return [
    'prose' => [
        'p1' => 'Progress displays how much of a task or quota is complete as a horizontal bar. Use it for uploads, onboarding steps, profile completeness and storage usage. Pass <code>value</code> and optionally <code>max</code>; the component clamps the filled part between 0 and 100% and exposes progressbar semantics to assistive technology. The component renders on the server and also includes a small Alpine component, <code>uiProgress</code>, for client-side value updates without a full re-render.',
    ],
    'examples' => [
        'interactive-playground' => [
            'title' => 'Interactive playground',
            'description' => 'Try every control to see how the bar, slider, number input and buttons stay in sync. Quick buttons jump to fixed percentages, the slider changes the value with pointer or keyboard, the number input accepts values from 0 to 100, Increase and Decrease change the value by 10, and Reset returns to the initial value 25.',
            'note' => 'The bar is updated through the library Alpine component <code>uiProgress</code>: the demo dispatches <code>ui-progress-set</code> with <code>detail.value</code> on the progressbar. The slider uses <code>ui-slider-set</code> and sends <code>ui-slider-change</code> back when the user moves it. All values are clamped to 0–100; the number field and buttons reflect the clamped value.',
        ],
        'progress-states' => [
            'title' => 'Progress states',
            'description' => 'Show the same component at different stages of a task: Empty (0%), In Progress (25%), Halfway (50%), Almost Complete (90%) and Complete (100%). Keep the label and percentage outside the bar.',
            'note' => 'At 0% the indicator is fully shifted out of the track; at 100% it fills the track. The default track is <code>h-1</code> with <code>bg-muted</code>; the indicator is <code>bg-primary</code>. Use <code>aria-label</code> on every bar because the component does not render visible text.',
        ],
        'labelled-tasks' => [
            'title' => 'Labelled tasks',
            'description' => 'Pair Progress with a task name and a percentage. The component renders only the bar and its ARIA attributes, so the visible label and number are always yours.',
            'note' => 'Keep the label short and put the number in a tabular-nums span so the text does not shift when the value changes. Use <code>aria-label</code> or <code>aria-labelledby</code> to give screen readers the same context.',
        ],
        'accessible-labels' => [
            'title' => 'Accessible labels',
            'description' => 'The progressbar has no visible label. Use aria-label for a short name or aria-labelledby to point at visible text. aria-valuetext is passed through for a human-readable value such as &quot;72 percent&quot; or &quot;3 of 4 GB&quot;.',
            'note' => 'The component computes <code>aria-valuemin</code>, <code>aria-valuemax</code> and <code>aria-valuenow</code> and excludes them from custom attributes. <code>aria-label</code>, <code>aria-labelledby</code> and <code>aria-valuetext</code> are passed to the root element unchanged. Progress is not focusable and has no keyboard interaction.',
        ],
        'simulation-start-pause-resume-and-reset' => [
            'title' => 'Simulation: start, pause, resume and reset',
            'description' => 'Start Simulation resets the bar to 0% and advances it by 2% every 100 ms until 100%. Pause stops the timer, Resume continues from the current value, and Reset returns to 0% and stops the timer. The simulation stops automatically at 100% and shows Completed.',
            'note' => 'Only one timer can exist: every start or resume clears the previous interval first, Start is disabled while running or paused, and repeated calls to the controller are ignored. The timer is cleared on <code>pagehide</code> and in Alpine <code>destroy()</code>. The bar honours <code>prefers-reduced-motion</code>: the indicator has <code>motion-reduce:transition-none</code>, so with reduced motion it jumps between values without the CSS transition.',
        ],
        'scenario-file-upload' => [
            'title' => 'Scenario: file upload',
            'description' => 'A realistic upload row with the visible label &quot;Uploading file&quot; and a dynamic percentage. Upload next chunk adds 15% (up to 100%); Reset returns to 35%.',
            'note' => 'The value lives in Alpine and is sent to the progressbar with <code>ui-progress-set</code>, so <code>aria-valuenow</code>, <code>data-value</code> and the fill update together. In a real upload, replace the button with progress events from your uploader or a Livewire property and re-render or dispatch the same event.',
        ],
        'scenario-installing-application' => [
            'title' => 'Scenario: installing application',
            'description' => 'An installation row with the visible label &quot;Installing application&quot; and a changing value. Next step advances by 25% through 0%, 25%, 50%, 75% and 100%; Reset returns to 0%.',
            'note' => 'The percentage label and the Progress bar share the same Alpine value. When the bar reaches 100% the Next step button is disabled.',
        ],
        'scenario-several-tasks' => [
            'title' => 'Scenario: several tasks',
            'description' => 'Render several Progress bars with different values to show a group of independent tasks or a checklist. Each bar has its own value and accessible name.',
            'note' => 'Give each progressbar a unique <code>aria-label</code> or <code>aria-labelledby</code> so screen-reader users can tell the tasks apart. Progress has no built-in list layout; the spacing and labels are ordinary Tailwind markup.',
        ],
        'custom-size-and-colour' => [
            'title' => 'Custom size and colour',
            'description' => 'Change the height, track colour and indicator colour with Tailwind utilities on class. Tailwind Merge lets h-2, h-3 and bg-* replace the default h-1 and bg-muted, while the arbitrary variant targets the inner indicator.',
            'note' => 'Use <code>[&amp;_[data-slot=progress-indicator]]:bg-emerald-500</code> to colour the fill without changing the component. Sizes stay in rem: <code>h-1</code> is 0.25rem, <code>h-2</code> is 0.5rem and <code>h-3</code> is 0.75rem.',
        ],
        'custom-maximum' => [
            'title' => 'Custom maximum',
            'description' => 'Set max to work in steps, files, megabytes or any other unit. The filled part is (value / max) * 100, and aria-valuemax reports max. All three bars below show the same visual fill of 25% except the last one, which shows 3 of 10 = 30%.',
            'note' => '<code>value=25, max=100</code> gives 25%; <code>value=50, max=200</code> gives 25%; <code>value=3, max=10</code> gives 30%. The accessible value is <code>aria-valuenow=value</code>, so a screen reader reports the number in your own unit.',
        ],
        'edge-values-and-clamping' => [
            'title' => 'Edge values and clamping',
            'description' => 'Review what happens at the limits. A negative value becomes 0, a value above max becomes max, and max of 0 or less renders an empty bar. aria-valuenow always stays inside 0..max so assistive technology receives a valid range.',
            'note' => 'For <code>value=-20</code> and <code>value=250</code> the visual fill and <code>aria-valuenow</code>, <code>data-value</code> are clamped: negative becomes 0, above max becomes max. With <code>max=0</code> the bar is empty, <code>aria-valuemax=0</code> and <code>aria-valuenow=0</code>. Non-numeric values also fall back to 0.',
        ],
        'blade-code-and-dynamic-values' => [
            'title' => 'Blade code and dynamic values',
            'description' => 'Progress accepts a static value or a value from a PHP variable. This preview shows both; in a real application $progress usually comes from server logic or a JavaScript integration.',
            'note' => 'Blade renders once on the server. Changing <code>$progress</code> in PHP later does not update the DOM by itself: the page must re-render (a new request, Livewire or an AJAX partial). For client-side updates without a full re-render, use the Alpine component <code>uiProgress</code>: call <code>Alpine.$data(root).setValue(50)</code> or dispatch <code>ui-progress-set</code> with <code>detail: { value: 50 }</code> on the progressbar. That updates <code>aria-valuenow</code>, <code>data-value</code> and the fill, as shown in the interactive examples above.',
        ],
    ],
    'api' => [
        'x-ui::progress' => [
            'description' => 'horizontal progress bar with progressbar accessibility semantics.',
            'props' => [
                'value' => 'Allowed: any numeric value (numeric strings are converted); clamped to 0..max — negative becomes 0, above max becomes max, non-numeric becomes 0. Affects visuals: yes (the fill). Affects ARIA: yes (aria-valuenow, data-value).',
                'max' => 'Allowed: positive numbers; 0, negative or non-numeric values render an empty bar with aria-valuemax=0. Affects visuals: yes (the percentage). Affects ARIA: yes (aria-valuemax, data-max).',
                'class' => 'Allowed: Tailwind utilities merged through Tailwind Merge. Use height utilities (h-2, h-3), track colour (bg-amber-500/15) or indicator colour with the arbitrary variant [&_[data-slot=progress-indicator]]:bg-emerald-500. Affects visuals: yes.',
                'aria-label' => 'Allowed: any string. Accessible name of the progressbar. Passed to the root element. Affects visuals: no; used by assistive technology.',
                'aria-labelledby' => 'Allowed: id of a visible element. Labels the progressbar. Passed to the root element. Affects visuals: no; used by assistive technology.',
                'aria-valuetext' => 'Allowed: any string. Optional human-readable text for the current value, for example &quot;3 of 4 GB&quot;. Passed to the root element unchanged. Affects visuals: no; not generated.',
                'any attributes' => 'Allowed: other attributes such as id or data-*; passed to the root element. The ARIA value attributes (aria-valuemin, aria-valuemax, aria-valuenow) and role are computed by the component and cannot be overridden. Affects visuals: only if the attribute is styled with CSS.',
            ],
            'events' => [
                'ui-progress-change' => 'Dispatched by uiProgress when setValue or ui-progress-set changes the value. Bubbles.',
            ],
            'notes' => '<p>Markup: root <code>div</code> with <code>role=&quot;progressbar&quot;</code>, <code>aria-valuemin=&quot;0&quot;</code>, <code>aria-valuemax</code> (resolved max), <code>aria-valuenow</code> (clamped value), <code>data-slot=&quot;progress&quot;</code>, <code>data-value</code>, <code>data-max</code> and <code>x-data=&quot;uiProgress({value, max})&quot;</code>. The child <code>div</code> with <code>data-slot=&quot;progress-indicator&quot;</code> has <code>size-full flex-1 bg-primary transition-all motion-reduce:transition-none</code> and an inline <code>transform: translateX(-N%)</code> that creates the fill. The track is <code>relative flex h-1 w-full items-center overflow-x-hidden rounded-full bg-muted</code>.</p>
      <p class="mt-2">Value handling: <code>resolvedMax = max(0, numeric(max))</code>, <code>current = max(0, min(resolvedMax, numeric(value)))</code>, <code>percentage = resolvedMax &gt; 0 ? current / resolvedMax * 100 : 0</code>. Examples: <code>value=25, max=100</code> gives 25%; <code>value=50, max=200</code> gives 25%; <code>value=3, max=10</code> gives 30%. Negative values render empty; values over max render full; <code>max=0</code> or negative renders empty. <code>aria-valuenow</code> is clamped, so it never exceeds <code>aria-valuemax</code>. There is no separate indeterminate state; use a Skeleton or Spinner when progress is unknown.</p>
      <p class="mt-2">Dynamic values: the Alpine component <code>uiProgress</code> listens to <code>ui-progress-set</code> on the progressbar root with <code>detail.value</code> and exposes <code>setValue(value)</code>. Both update <code>aria-valuenow</code>, <code>data-value</code>, <code>aria-valuemax</code> and the indicator style, then dispatch <code>ui-progress-change</code> when the value changed. Example: <code>const root = $refs.progressWrap.querySelector(&quot;[data-slot=progress]&quot;); root.dispatchEvent(new CustomEvent(&quot;ui-progress-set&quot;, { detail: { value: 60 } }));</code> or <code>Alpine.$data(root).setValue(60)</code>. Multiple progress bars work independently. <code>max</code> is set at render time; to change it, re-render the component. The component has no polling and no timers. In server-rendered apps, update <code>value</code> on the server (Livewire, a full request) or patch it with the Alpine API from JavaScript; Blade alone does not update the DOM when a PHP variable changes.</p>
      <p class="mt-2">A11y: the component has no built-in visible label or percentage text — add your own label row and set <code>aria-label</code> or <code>aria-labelledby</code>. <code>aria-valuetext</code> is not generated, so add it when the visual fill needs a textual equivalent such as &quot;3 of 4 GB&quot;. Progress has no focusable element and no keyboard interaction.</p>
      <p class="mt-2">Styling and limitations: no variants, sizes, vertical orientation or label slot are built in; width is 100% of the parent, so constrain it with a wrapper or <code>class</code>. <code>class</code> is merged with Tailwind Merge: height and track colour override the defaults, and <code>[&amp;_[data-slot=progress-indicator]]:bg-emerald-500</code> colours the indicator. The transition respects <code>prefers-reduced-motion</code> through <code>motion-reduce:transition-none</code>. Only <code>value</code> and <code>max</code> are props; all other supported attributes are listed above.</p>',
        ],
    ],
];
