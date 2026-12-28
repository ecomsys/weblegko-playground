<?php

return [
    'prose' => [
        'p1' => 'Questionnaire is a multi-step form for asking one question at a time. It shows one item per step, validates required items, supports skipping, progress text, choice shortcuts and collects answers into one object on submit.',
    ],
    'examples' => [
        'multi-step-questionnaire' => [
            'title' => 'Multi-step questionnaire',
            'description' => 'Each Questionnaire Item is one step. Progress shows the current position. Previous is disabled on the first step; Next is replaced by Submit on the last step; Skip appears only on skippable items. On submit the component hides the questions and dispatches ui-questionnaire-submit with the answers object.',
            'note' => 'Required items with no checked choice and no typed text show the Questionnaire Error message and focus the first choice. Enter inside a text input moves to the next step or submits. Shortcuts 1/2/3 select a choice when focus is not in a text field.',
        ],
        'required-validation' => [
            'title' => 'Required validation',
            'description' => 'Required items block Next until they have a checked choice or non-empty text input. The error message comes from the error component message attribute and is hidden again on the next change. The last item is a required email input; Submit validates it before finishing.',
        ],
        'choice-shortcuts' => [
            'title' => 'Choice shortcuts',
            'description' => 'Set shortcut on a choice to show a key hint. Pressing that key selects the choice while focus is not inside a text field. Disabled choices ignore their shortcut.',
            'note' => 'Shortcuts use a single character such as <code>1</code> or <code>a</code>. Focus on the first choice with Tab, then press a key, or use the shortcut while focus is anywhere in the questionnaire.',
        ],
        'custom-buttons-and-labels' => [
            'title' => 'Custom buttons and labels',
            'description' => 'Questionnaire Next, Previous, Skip and Submit extend Button, so they accept variant, size and custom slot text. Use them for a different tone or a compact layout.',
        ],
    ],
    'api' => [
        'x-ui::questionnaire' => [
            'description' => 'renders a multi-step form that displays one questionnaire item at a time.',
            'props' => [
                'class' => 'Applied to the form element.',
            ],
            'events' => [
                'ui-questionnaire-submit' => 'Dispatched on finish with collected answers keyed by item name.',
            ],
            'slots' => [
                'default' => 'Questionnaire Progress, Questionnaire Item elements and Questionnaire Actions.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::questionnaire-progress</code> — step counter; text is updated automatically (&quot;Question 1 of 3&quot;, then &quot;Completed&quot;).</li>
        <li><code>x-ui::questionnaire-item</code> — one step; props <code>name</code> (required), <code>required</code> (default false), <code>skippable</code> (default false).</li>
        <li><code>x-ui::questionnaire-title</code>, <code>x-ui::questionnaire-description</code> — heading and helper text.</li>
        <li><code>x-ui::questionnaire-choices</code>, <code>x-ui::questionnaire-choice</code> — choice list; choice props <code>value</code> (required), <code>type</code> (<code>radio</code> default, <code>checkbox</code>), <code>name</code> (optional; defaults to the item name), <code>checked</code>, <code>disabled</code>, <code>shortcut</code>. Use <code>x-ui::questionnaire-choice-description</code> inside a choice for secondary text.</li>
        <li><code>x-ui::questionnaire-input</code> — single-line input; prop <code>type</code> (default <code>text</code>); other attributes pass to the input. Textareas are not supported.</li>
        <li><code>x-ui::questionnaire-error</code> — error message; set <code>message</code> for the text. It is hidden until validation fails and has <code>role=&quot;alert&quot;</code>.</li>
        <li><code>x-ui::questionnaire-actions</code>, <code>x-ui::questionnaire-previous</code>, <code>questionnaire-next</code>, <code>questionnaire-skip</code>, <code>questionnaire-submit</code> — action row. The buttons extend Button and accept <code>variant</code> and <code>size</code>. Previous is disabled on step 1; Next is hidden on the last step; Submit is shown on the last step; Skip is shown only for skippable items.</li>
      </ul>
      <p class="mt-2">Enter in a single-line input triggers the next action. Choice shortcuts work when focus is not in a text field. <code>finish()</code> validates the current required item, collects answers, hides the questions and actions, sets the progress to &quot;Completed&quot; and dispatches the submit event. Call <code>Alpine.$data(root).reset()</code> to restore the first step and clear all answers, or listen for the default form submit which is prevented and calls <code>finish()</code>.</p>',
        ],
    ],
];
