<?php

return [
    'prose' => [
        'p1' => 'Button triggers an action or a navigation. Use it for the main action of a block, for form submission and for links that must look like actions.
    The component renders a native <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;button&gt;</code> by default, or an <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">&lt;a&gt;</code> when you set <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-xs text-foreground">href</code>.',
    ],
    'examples' => [
        'variants' => [
            'title' => 'Variants',
            'description' => 'Six visual variants for different levels of emphasis. Use one primary action per block and outline or ghost for secondary actions.',
        ],
        'sizes' => [
            'title' => 'Sizes',
            'description' => 'Eight sizes from extra small to large icon-only buttons. Icon sizes keep a square shape and need an aria-label.',
            'note' => '<code>xs</code>, <code>icon-xs</code> and <code>icon-sm</code> align with compact toolbars and cards. Use <code>icon</code> for standard toolbars and <code>icon-lg</code> for touch targets.',
        ],
        'with-icons' => [
            'title' => 'With icons',
            'description' => 'Icons can go before or after the label, or replace the label for icon-only buttons. Use data-icon to let the button adjust its padding.',
            'note' => 'Always add <code>aria-label</code> to icon-only buttons. Do not add <code>size-*</code> classes to icons inside the default size: the button sizes them to <code>1rem</code> automatically.',
        ],
        'states' => [
            'title' => 'States',
            'description' => 'Disabled, loading and invalid states. A loading button shows a Spinner, keeps its width and blocks repeated clicks.',
            'note' => 'The component has no built-in <code>loading</code> prop. Compose it from a disabled button and <code>&lt;x-ui::spinner /&gt;</code>. For server validation errors, set <code>aria-invalid=&quot;true&quot;</code> — the button gets the destructive ring.',
        ],
        'interactive-loading-example' => [
            'title' => 'Interactive loading example',
            'description' => 'Click the button to start a fake saving request. It switches to the loading state for one second, then returns to normal.',
            'note' => 'Blade renders only the initial state. The behavior comes from Alpine <code>x-data</code> and <code>x-bind</code> attributes that you pass to the component; they land on the root element.',
        ],
        'link-button' => [
            'title' => 'Link button',
            'description' => 'Set href or as=&quot;a&quot; to render an anchor with button styles. Use it for navigation, not for actions.',
            'note' => 'Weblegko UI has no <code>asChild</code>. The same result is achieved with <code>href</code> or <code>as=&quot;a&quot;</code>. For a disabled link use <code>aria-disabled=&quot;true&quot;</code> and <code>tabindex=&quot;-1&quot;</code>.',
        ],
        'in-forms-and-custom-classes' => [
            'title' => 'In forms and custom classes',
            'description' => 'Buttons accept native form attributes and any Tailwind classes. A custom class is merged with the base styles.',
            'note' => '<code>type=&quot;submit&quot;</code> submits the nearest form. The default type is <code>button</code>, so a button inside a form does not submit it by accident.',
        ],
        'button-group-composition' => [
            'title' => 'Button group composition',
            'description' => 'Group related buttons into a single control row. Button Group removes double borders and inner rounding for you.',
        ],
    ],
    'api' => [
        'x-ui::button' => [
            'description' => 'renders a button or an anchor with button styles.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the component\'s internal classes via Tailwind Merge.',
                'variant' => 'Visual style: default, outline, secondary, ghost, destructive, link.',
                'size' => 'Size: default, xs, sm, lg, icon, icon-xs, icon-sm, icon-lg.',
                'type' => 'Native button type: button, submit or reset. Used only when the root is a button.',
                'href' => 'Sets the link target and renders an anchor element.',
                'as' => 'Force the root element: a renders an anchor, any other value renders a button.',
            ],
            'slots' => [
                'default' => 'Button label and content. Icons, Spinner and text are allowed.',
            ],
            'notes' => 'All other attributes (class, disabled, aria-*, data-*, Alpine x-* and form attributes) are passed to the root element. Use <code>data-icon="inline-start"</code> or <code>data-icon="inline-end"</code> on an icon to get compact padding. There is no <code>asChild</code>: use <code>href</code> or <code>as="a"</code> for links.',
        ],
    ],
];
