<?php

return [
    'prose' => [
        'p1' => 'Sidebar is a collapsible application navigation panel. Use Sidebar Provider to wrap the sidebar and the page content, then put Sidebar on the left or right and Sidebar Inset around the main area. It supports icon-only collapsing, floating and inset variants, submenus, badges, skeletons, keyboard shortcut Ctrl/Cmd+B, cookie persistence and a mobile offcanvas mode with an overlay, focus trap and body scroll lock.',
    ],
    'examples' => [
        'basic-collapsible-sidebar' => [
            'title' => 'Basic collapsible sidebar',
            'description' => 'Put Sidebar Provider around Sidebar and Sidebar Inset. Sidebar Header, Sidebar Content and Sidebar Footer keep their slots inside the panel. Sidebar Menu Button links use the active prop for the current page; Sidebar Rail and Sidebar Trigger toggle the sidebar.',
            'note' => 'The demo sets persist=&quot;false&quot; so it does not write the sidebar_state cookie. The wrapper fixes the height and makes the sidebar container absolute for the preview; in a real layout the provider uses min-h-svh.',
        ],
        'floating-sidebar-on-the-right-with-menu-states' => [
            'title' => 'Floating sidebar on the right with menu states',
            'description' => 'Sidebar accepts side=&quot;right&quot;, variant=&quot;floating&quot; and collapsible=&quot;offcanvas&quot;. Sidebar Menu Button supports sizes sm, default and lg, variants default and outline, active, disabled and a tooltip (rendered as the native title attribute). Sidebar Menu Action with show-on-hover appears on hover and focus.',
            'note' => 'Sidebar Menu Sub, Sidebar Menu Sub Item and Sidebar Menu Sub Button build nested navigation. Sidebar Separator takes orientation horizontal or vertical.',
        ],
        'inset-variant-search-and-collapsed-initial-state' => [
            'title' => 'Inset variant, search and collapsed initial state',
            'description' => 'Use variant=&quot;inset&quot; for an inset page background. Pass :open=&quot;false&quot; to Sidebar Provider to start collapsed; with collapsible=&quot;icon&quot; only icons remain until the trigger expands the sidebar. Sidebar Input places a search field inside a group.',
            'note' => 'Sidebar Provider props: open (initial state), shortcut (keyboard shortcut letter, default b with Ctrl/Cmd) and persist (cookie sidebar_state, default true). The demo disables persistence.',
        ],
    ],
    'api' => [
        'x-ui::sidebar' => [
            'description' => 'renders the collapsible navigation panel; wrap it with Sidebar Provider and the page with Sidebar Inset.',
            'props' => [
                'side' => 'left or right. Sets the panel edge and rail position.',
                'variant' => 'sidebar, floating or inset. Controls the panel background, border and inset spacing.',
                'collapsible' => 'offcanvas, icon or none. icon hides labels and keeps icons when collapsed; none disables collapsing.',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Sidebar Header, Sidebar Content, Sidebar Footer and optional Sidebar Rail.',
            ],
            'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::sidebar-provider</code> — state wrapper; props <code>open</code> (bool|null initial state), <code>shortcut</code> (string, default <code>b</code>, toggles with Ctrl/Cmd+letter), <code>persist</code> (bool, default true; writes the <code>sidebar_state</code> cookie for 7 days). Provides <code>uiSidebar</code> state to all descendants.</li>
        <li><code>x-ui::sidebar</code> — panel; props <code>side</code>, <code>variant</code>, <code>collapsible</code>. Root attributes mirror state: <code>data-state=&quot;expanded|collapsed&quot;</code>, <code>data-mobile-open</code>, <code>data-side</code>, <code>data-variant</code>, <code>data-collapsible</code>.</li>
        <li><code>x-ui::sidebar-trigger</code> — toggle button with panel icon and <code>sr-only</code> label; prop <code>disabled</code>.</li>
        <li><code>x-ui::sidebar-rail</code> — edge click area to toggle the sidebar; hidden on mobile, <code>tabindex=&quot;-1&quot;</code>.</li>
        <li><code>x-ui::sidebar-inset</code> — <code>main</code> content wrapper for the page area next to the sidebar.</li>
        <li><code>x-ui::sidebar-header</code>, <code>x-ui::sidebar-footer</code>, <code>x-ui::sidebar-content</code> — layout regions; content scrolls vertically without visible scrollbar.</li>
        <li><code>x-ui::sidebar-group</code> — relative group; <code>x-ui::sidebar-group-label</code> heading; <code>x-ui::sidebar-group-action</code> button in the group corner; <code>x-ui::sidebar-group-content</code> wrapper.</li>
        <li><code>x-ui::sidebar-menu</code> / <code>x-ui::sidebar-menu-item</code> — list and item (<code>li</code>).</li>
        <li><code>x-ui::sidebar-menu-button</code> — button or anchor (when <code>href</code> is set); props <code>href</code>, <code>active</code>, <code>variant</code> (<code>default</code>, <code>outline</code>), <code>size</code> (<code>default</code>, <code>sm</code>, <code>lg</code>), <code>tooltip</code> (sets the native <code>title</code> attribute), <code>disabled</code>.</li>
        <li><code>x-ui::sidebar-menu-action</code> — corner button; prop <code>show-on-hover</code> (bool, hidden until hover/focus on desktop). <code>x-ui::sidebar-menu-badge</code> — right-aligned badge. <code>x-ui::sidebar-menu-skeleton</code> — loading placeholder; prop <code>show-icon</code>.</li>
        <li><code>x-ui::sidebar-menu-sub</code>, <code>x-ui::sidebar-menu-sub-item</code>, <code>x-ui::sidebar-menu-sub-button</code> — nested submenu; sub button props <code>href</code>, <code>active</code>, <code>size</code> (<code>md</code> default, <code>sm</code>).</li>
        <li><code>x-ui::sidebar-input</code> — HTML input with sidebar styles. <code>x-ui::sidebar-separator</code> — prop <code>orientation</code> (<code>horizontal</code> default, <code>vertical</code>).</li>
      </ul>
      <p class="mt-2">A11y and keyboard: the trigger is a native button, menu buttons use <code>active</code> for <code>data-active</code> and anchors/buttons for navigation. Ctrl/Cmd+B toggles the sidebar on desktop and mobile. On mobile (below the <code>md</code> breakpoint) the sidebar opens as an offcanvas panel with an overlay: body scroll is locked, focus moves into the panel, Tab cycles inside it, Escape closes it and focus returns to the previous element. The provider wrapper handles this state, not the Sidebar panel itself.</p>
      <p class="mt-2">Limitations: Sidebar is a layout component, not a floating menu. Its mobile overlay is <code>position: fixed</code> inside the sidebar markup and is not portaled; the component manages body scroll lock for mobile open state. There are no custom events for open state; use the initial <code>open</code> prop and cookie persistence, or manage state around it. The <code>tooltip</code> prop renders a native <code>title</code> attribute, not the Tooltip component. Collapsed icon mode requires icons inside buttons. The demo needs a sized wrapper when embedded in a page; in an application the provider root uses <code>min-h-svh</code>.</p>',
        ],
    ],
];
