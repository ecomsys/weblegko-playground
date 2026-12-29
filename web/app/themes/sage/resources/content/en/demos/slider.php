<?php

return [
    'prose' => [
        'p1' => 'Slider selects a number or a range with one or two thumbs. It supports horizontal and vertical orientation, mouse, touch and keyboard control, ARIA attributes on each thumb, hidden inputs for forms and a <code>ui-slider-change</code> event.',
    ],
    'examples' => [
        'single-slider' => [
            'title' => 'Single slider',
            'description' => 'Pass a number to value for one thumb. min, max and step define the allowed values. Drag the thumb or click the track; the value is shown below.',
            'note' => 'The track is 0.25rem high and the thumb is 0.75rem — sizes stay in rem and scale with the root font size.',
        ],
        'step-and-custom-range' => [
            'title' => 'Step and custom range',
            'description' => 'Use step to snap values and a custom min/max for other scales. This example steps by 5 from -20 to 120.',
        ],
        'range-slider-with-two-thumbs' => [
            'title' => 'Range slider with two thumbs',
            'description' => 'Pass an array of two numbers to value to get a range slider. Thumbs cannot cross each other and keep at least one step between them. The aria-label for each thumb is set with the labels prop.',
            'note' => 'The event detail value is an array of two numbers. Use <code>detail.values</code> when you always need an array, also for one thumb.',
        ],
        'value-labels-above-thumbs' => [
            'title' => 'Value labels above thumbs',
            'description' => 'Place your own bubbles above the track and move them with the live values. This is a common pattern for filters and price selectors.',
            'note' => 'The example uses the slider scale: <code>(value - min) / (max - min) * 100%</code>. The bubbles do not block pointer events, so dragging works under them.',
        ],
        'programmatic-value-change' => [
            'title' => 'Programmatic value change',
            'description' => 'Set the slider from your own code with the setValue method on the Alpine data. The buttons below jump to 25, 50 and 100. This pattern is useful for presets and reset buttons.',
            'note' => 'Put <code>x-ref</code> on a wrapper element, find the slider root, then call <code>Alpine.$data(root).setValue(50)</code>. You can also dispatch a <code>ui-slider-set</code> event on the slider root with <code>detail.value</code>.',
        ],
        'disabled' => [
            'title' => 'Disabled',
            'description' => 'A disabled slider dims, cannot be dragged, cannot be focused and does not send events.',
        ],
        'vertical-orientation' => [
            'title' => 'Vertical orientation',
            'description' => 'Set orientation=&quot;vertical&quot; for a column slider. The slider has a minimum height of 10rem and fills the parent height when the parent has a fixed height.',
            'note' => 'Use vertical sliders for volume mixers, zoom controls and brightness. The value axis goes from bottom (min) to top (max).',
        ],
        'keyboard-control' => [
            'title' => 'Keyboard control',
            'description' => 'Each thumb is a focusable slider with role=&quot;slider&quot;. Tab moves to a thumb, Arrow keys change the value by one step, Page Up and Page Down change it by 10% of the range, and Home and End jump to min and max.',
            'note' => 'Arrow Up and Arrow Down work for both orientations, so vertical sliders and keyboards without arrow left/right are usable. With two thumbs the focused thumb respects its neighbor bounds.',
        ],
        'form-submission' => [
            'title' => 'Form submission',
            'description' => 'Add a name and the slider renders hidden inputs with the current values. A single slider submits one value; a range slider submits two values under name[].',
        ],
    ],
    'api' => [
        'x-ui::slider' => [
            'description' => 'renders a slider with one or more thumbs and hidden inputs when name is set.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'value' => 'Initial value. A number gives one thumb; an array of numbers gives a range slider with one thumb per item.',
                'min' => 'Minimum value.',
                'max' => 'Maximum value.',
                'step' => 'Step between allowed values.',
                'disabled' => 'Disables dragging, focus and events.',
                'orientation' => 'horizontal or vertical.',
                'name' => 'Form field name. Hidden inputs are rendered with the current values; ranges use name[].',
                'id' => 'Id of the slider root element.',
                'labels' => 'ARIA labels for the thumbs. A string is used for all thumbs; an array sets one label per thumb.',
                'aria-label' => 'Fallback label when labels is not set. The attribute is removed from the root and placed on the thumb.',
            ],
            'events' => [
                'ui-slider-change' => 'Dispatched when a value changes. Bubbles.',
            ],
            'notes' => '<p class="font-medium text-foreground">Programmatic control</p>
      <p class="mt-1">Each thumb has <code>role=&quot;slider&quot;</code>, <code>aria-valuemin</code>, <code>aria-valuemax</code>, <code>aria-valuenow</code>, <code>aria-orientation</code> and <code>aria-disabled</code>. The range cannot cross: a thumb stops one step before its neighbor. Use <code>Alpine.$data($refs.slider).setValue(value)</code> or dispatch <code>ui-slider-set</code> on the root with <code>detail.value</code> to change the value from code. The component supports mouse, touch and keyboard: arrows, Home, End, Page Up and Page Down.</p>',
        ],
    ],
];
