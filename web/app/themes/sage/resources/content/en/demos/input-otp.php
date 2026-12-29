<?php

return [
    'prose' => [
        'p1' => 'Input OTP collects a one-time code in separate character slots. A single hidden input receives typing, pasting and keyboard navigation, so screen readers and password managers treat it as one field.',
    ],
    'examples' => [
        'basic-one-time-code' => [
            'title' => 'Basic one-time code',
            'description' => 'Set maxLength to the code length and add one Input OTP Slot per character inside an Input OTP Group. The hidden input has a label and autocomplete=&quot;one-time-code&quot; for mobile code autofill.',
            'note' => 'The event <code>ui-input-otp-change</code> contains the current <code>value</code>. Empty slots show a caret in the active slot while the field is focused. Typing, pasting a full code (which replaces the value) and Backspace work.',
        ],
        'with-separator' => [
            'title' => 'With separator',
            'description' => 'Split a six-digit code into two groups of three with Input OTP Separator. This makes long codes easier to read on narrow screens.',
        ],
        'pattern-and-length' => [
            'title' => 'Pattern and length',
            'description' => 'maxLength sets the number of accepted characters. pattern is a regular expression tested on each character; numeric mode is the default, and this example accepts letters and digits for a 4-character code.',
            'note' => 'Use a simple character pattern such as <code>[0-9]*</code> or <code>[a-zA-Z0-9]</code>. Invalid characters are removed on input and paste.',
        ],
        'disabled-and-invalid' => [
            'title' => 'Disabled and invalid',
            'description' => 'A disabled code is dimmed and ignores clicks. An invalid code shows the destructive border on every slot and the ring on the active slot. Wrap it in Field with an error message for validation.',
        ],
        'custom-slot-size' => [
            'title' => 'Custom slot size',
            'description' => 'Slots are 2.25rem squares by default. Add classes to Input OTP Slot to make them larger for touch input or smaller for dense layouts.',
        ],
        'in-a-form' => [
            'title' => 'In a form',
            'description' => 'The component renders a hidden input with the name and a bound value, so the code submits with a form. This example shows the value read from FormData.',
        ],
    ],
    'api' => [
        'x-ui::input-otp' => [
            'description' => 'renders one hidden input and visible slots for a one-time code.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'maxLength' => 'Number of characters and slots.',
                'value' => 'Initial code value.',
                'name' => 'Form field name for the hidden input.',
                'id' => 'Id of the hidden input; connect a label with for.',
                'pattern' => 'Regular expression for one allowed character (for example [0-9]*). Invalid characters are removed.',
                'inputMode' => 'Native inputmode for the hidden input.',
                'autocomplete' => 'Native autocomplete token for code autofill.',
                'label' => 'aria-label for the hidden input.',
                'disabled' => 'Blocks input and focus.',
                'invalid' => 'Sets data-invalid and the destructive styling.',
            ],
            'events' => [
                'ui-input-otp-change' => 'Dispatched when the value changes. Bubbles.',
            ],
            'slots' => [
                'default' => 'Input OTP Group elements with Input OTP Slot components and optional Input OTP Separator.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::input-otp-group</code> — flex row of slots.</li>
        <li><code>x-ui::input-otp-slot</code> — visible character cell; prop <code>index</code> (0-based). Set size classes here (default <code>size-9</code>).</li>
        <li><code>x-ui::input-otp-separator</code> — separator between groups.</li>
      </ul>
      <p class="mt-2">The hidden input covers the slots (<code>opacity-0</code>) and handles typing, paste, Arrow keys, Home, End and Backspace. Clicking anywhere in the component focuses it. The hidden input has <code>aria-label</code> and <code>aria-invalid</code>. There is no <code>required</code> validation on the hidden input: validate the code in your form logic.</p>',
        ],
    ],
];
