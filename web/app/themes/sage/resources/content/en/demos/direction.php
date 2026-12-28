<?php

return [
    'prose' => [
        'p1' => 'Direction sets the text direction for a subtree. Wrap content in Direction with dir=&quot;ltr&quot; (default) or dir=&quot;rtl&quot; to switch reading direction, text alignment and logical spacing for that part of the page. Use it for Arabic, Hebrew or Persian interfaces and for isolated RTL content inside an LTR layout. The root uses display: contents, so it adds no box of its own.',
    ],
    'examples' => [
        'left-to-right-and-right-to-left-panels' => [
            'title' => 'Left-to-right and right-to-left panels',
            'description' => 'Each panel is a normal bordered container with Direction inside it. In the LTR panel the text starts on the left and the buttons follow left to right; in the RTL panel the text starts on the right and the buttons are mirrored because logical properties and flex direction follow dir.',
            'note' => 'Direction is display: contents, so it cannot carry the visible border or padding itself — put those classes on the surrounding element, as done here.',
        ],
        'nested-direction' => [
            'title' => 'Nested direction',
            'description' => 'Direction can be nested: a Direction with dir=&quot;ltr&quot; inside an RTL container restores left-to-right direction for a code snippet, a phone number or an embedded widget while the surrounding page stays RTL.',
            'note' => 'Nested dir attributes are standard HTML behavior; the component simply renders the dir attribute on a display: contents wrapper.',
        ],
        'interactive-direction-toggle' => [
            'title' => 'Interactive direction toggle',
            'description' => 'For runtime switching, bind the dir attribute on a normal container with Alpine. The direction changes immediately and text alignment and flex order follow without a reload. Direction itself is a static wrapper and has no JavaScript state.',
            'note' => 'Use x-bind:dir for dynamic changes and x-ui::direction for static subtrees. Both set the native dir attribute, so children follow standard HTML rules.',
        ],
    ],
    'api' => [
        'x-ui::direction' => [
            'description' => 'sets the text direction for a subtree.',
            'props' => [
                'dir' => 'ltr or rtl. Any other value is written to the dir attribute as given.',
                'class' => 'Merged with the root classes; the root is display: contents, so box styles on it have no visual effect.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Content whose direction should follow dir.',
            ],
            'notes' => '<p>The root is a <code>div</code> with <code>data-slot=&quot;direction&quot;</code>, <code>dir=&quot;…&quot;</code> and class <code>contents</code>. It has no JavaScript, no state and no events. It sets the browser-native <code>dir</code> attribute, which controls text direction, alignment (start/end), flex and grid row direction, scrollbar side and form control alignment for all descendants.</p>
      <p class="mt-2">Usage notes: because the root is <code>display: contents</code>, it generates no box — give borders, padding, background and grid classes to a parent element and wrap that content in Direction. The default is <code>dir=&quot;ltr&quot;</code>; pass <code>dir=&quot;rtl&quot;</code> for right-to-left content. Nested Direction components work as normal nested HTML <code>dir</code> attributes. For server-side language switching set <code>dir</code> on the page <code>html</code> or layout wrapper; Direction is useful for a part of the page or for isolated values such as phone numbers or code.</p>
      <p class="mt-2">Dynamic values: Direction renders a static attribute; for runtime toggling use <code>x-bind:dir</code> on a normal container (see the interactive example) or re-render the component. Direction does not set <code>lang</code>; add <code>lang=&quot;ar&quot;</code> or similar on the content element for screen-reader pronunciation.</p>
      <p class="mt-2">Limitations: the component is a thin wrapper around the native <code>dir</code> attribute, not a translation or i18n system. Logical Tailwind utilities (ms-*, me-*, ps-*, pe-*, start-*, end-*, text-start/text-end) respect direction automatically; physical utilities such as ml-* and text-left do not. Third-party widgets that set their own <code>dir</code> override this subtree. Floating panels are portaled to the end of body, outside the Direction wrapper, so a portaled panel does not inherit a subtree RTL direction unless you set <code>dir</code> on that panel or on the document; inline panels keep the surrounding direction.</p>',
        ],
    ],
];
