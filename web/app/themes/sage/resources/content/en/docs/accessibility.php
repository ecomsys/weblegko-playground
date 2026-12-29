<?php

return [
    'title' => 'Accessibility',
    'description' => 'ARIA roles, keyboard navigation, focus management and component behavior as implemented today.',
    'codeTitles' => [],
    'body' => '  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">What the library implements</h2>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Weblegko UI follows the shadcn/ui markup and interaction patterns. Components set roles, ARIA attributes
      and data attributes, and interactive modules add keyboard handling and focus management. The library has
      not been audited against WCAG by a third party, and automated checks do not replace testing with a real
      screen reader. The sections below describe the behavior that is present in the code.
    </p>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Dialogs, sheets, drawers and alert dialogs</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>Content is portaled to the body through Alpine teleport. Dialog, Sheet and Drawer content have role="dialog"; Alert Dialog content has role="alertdialog". All use aria-modal="true" and tabindex="-1".</li>
      <li>Triggers have aria-haspopup="dialog" and bind aria-expanded to the open state. Disabled triggers do not open the dialog.</li>
      <li>When a dialog opens, focus moves to an element with the autofocus attribute if present, otherwise to the first focusable element, otherwise to the content root. Tab and Shift+Tab stay inside the content while it is open.</li>
      <li>Escape closes all four dialog types. The Dialog, Sheet and Drawer also close on backdrop click; Alert Dialog ignores backdrop clicks by default (closeOnBackdrop is false).</li>
      <li>While open, body scrolling is locked (body overflow hidden). On close, focus returns to the element that had focus before the trigger opened the dialog.</li>
      <li>Dialog Content renders a close button by default (show-close="true" on the component). Drawer handles are buttons with aria-label="Drag to close".</li>
    </ul>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Popover</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>The trigger is a button with aria-haspopup="dialog" and aria-expanded bound to the open state.</li>
      <li>Popover Content has role="dialog" and tabindex="-1". When it opens, focus moves to the content.</li>
      <li>Escape closes the popover and returns focus to the trigger. Clicking outside closes it. Moving focus outside the trigger and content closes it through a focusout handler.</li>
      <li>The popover is a floating layer positioned from the trigger. Its content is portaled to the shared portal root and follows the trigger on scroll and resize. The content uses focusout and outside click, not a full modal focus trap.</li>
    </ul>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Tooltip</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>The tooltip trigger renders a native button with type="button". It opens on mouseenter and focus, and closes on mouseleave and blur.</li>
      <li>Escape hides an open tooltip through a window keydown listener on the tooltip root. The content has role="tooltip" and data-state open or closed.</li>
      <li>The tooltip content has pointer-events-none, so it never blocks clicks. The arrow element is aria-hidden="true".</li>
      <li>The content is portaled and positioned with fixed coordinates. It closes when the trigger leaves the viewport or a clipped scroll ancestor.</li>
      <li>The trigger does not receive an automatic aria-describedby that points to the tooltip content. The visible trigger text must carry the accessible name; for icon-only triggers add aria-label. Tooltips are not a substitute for labels or for controls inside a form.</li>
    </ul>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Menus, selects, comboboxes and commands</h2>
    <div class="overflow-x-auto rounded-xl border border-border">
      <table class="w-full min-w-[40rem] border-collapse text-left text-sm">
        <thead class="bg-muted/50 text-xs text-muted-foreground">
          <tr>
            <th class="px-3 py-2 font-medium">Component</th>
            <th class="px-3 py-2 font-medium">Roles and attributes</th>
            <th class="px-3 py-2 font-medium">Keyboard behavior in the current code</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Dropdown Menu, Menubar</td>
            <td class="px-3 py-2 text-muted-foreground">Trigger has aria-haspopup="menu" and aria-expanded. Content has role="menu" and tabindex="-1"; items have role="menuitem" and tabindex="-1", disabled items are disabled and data-disabled="true".</td>
            <td class="px-3 py-2 text-muted-foreground">Arrow keys move through items, Enter or Space selects, Escape closes and returns focus to the trigger, Home and End jump to the ends. Pointing at an item focuses it.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Context Menu</td>
            <td class="px-3 py-2 text-muted-foreground">Content and items use menu and menuitem roles. The trigger is an unstyled div with tabindex="-1" and opens on the contextmenu event.</td>
            <td class="px-3 py-2 text-muted-foreground">Menu navigation uses the same keys as Dropdown Menu. The trigger itself is not in the tab order; add your own keyboard entry point or focusable markup if users must open it without a pointer.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Select</td>
            <td class="px-3 py-2 text-muted-foreground">Trigger has role="combobox", aria-haspopup="listbox" and aria-expanded. Content has role="listbox"; items have role="option" and aria-selected.</td>
            <td class="px-3 py-2 text-muted-foreground">Trigger opens with Enter, Space or ArrowDown, Arrow keys and Home/End move through options, Enter or Space selects, Escape closes and returns focus to the trigger, Tab closes. A hidden input carries the value when name is set.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Combobox</td>
            <td class="px-3 py-2 text-muted-foreground">Input has role="combobox", aria-autocomplete="list", aria-haspopup="listbox" and bounds aria-expanded. Clear and toggle buttons have aria-label and tabindex="-1".</td>
            <td class="px-3 py-2 text-muted-foreground">ArrowUp/ArrowDown navigate; Home/End jump; Enter chooses the active option; Escape closes; Tab closes. Filtering happens as you type.</td>
          </tr>
          <tr class="border-t border-border align-top">
            <td class="whitespace-nowrap px-3 py-2 font-medium text-foreground">Command</td>
            <td class="px-3 py-2 text-muted-foreground">Items have role="option" with aria-selected and data-selected state. Disabled items are marked with data-disabled="true".</td>
            <td class="px-3 py-2 text-muted-foreground">ArrowUp/ArrowDown, Home/End and Enter are handled by uiCommand. The component emits selection; the command itself does not manage a global shortcut.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Tabs, accordions, toggles and form controls</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>Tabs List has role="tablist"; each trigger has role="tab", aria-selected and a roving tabindex. Arrow keys move between tabs in the current orientation, Home and End jump to the first and last tab, and Tab Content has role="tabpanel".</li>
      <li>Accordion triggers bind aria-expanded and data-state; ArrowDown/ArrowUp, Home and End move between triggers. The accordion root handles keydown; Enter/Space activation comes from the native button.</li>
      <li>Toggle and Toggle Group use buttons with aria-pressed; Checkbox and Switch use native inputs with labels; Radio Group uses role="radiogroup" and native radio inputs; Slider uses a native range input.</li>
      <li>Date Time Picker opens a combined dialog with calendar and time. The trigger has role="combobox", aria-haspopup="dialog", aria-expanded, aria-controls, aria-required and aria-invalid; the selected value is exposed as the field value. The calendar uses role="grid" with role="row", role="columnheader" and role="gridcell" (aria-selected and aria-current="date"), the hour and minute lists use role="listbox" with role="option", aria-selected and roving tabindex, and the AM/PM switch uses aria-pressed. Arrow keys, Home/End and PageUp/PageDown move through the calendar, arrow keys, Home and End move through the time lists, and ArrowLeft/ArrowRight switch between hours and minutes. Tab leaves the popup without a focus trap; Escape and Done close the popup and return focus to the trigger.</li>
      <li>Time Picker is a standalone time-only dialog without a calendar. The trigger has role="combobox", aria-haspopup="dialog", aria-expanded, aria-controls, aria-required and aria-invalid; the selected time is exposed as the field value. The hour and minute lists use role="listbox" with role="option", aria-selected and roving tabindex, and the AM/PM switch uses aria-pressed. Arrow keys, Home and End move and select time values, ArrowLeft/ArrowRight switch between hours and minutes, Tab leaves the popup without a focus trap, and Escape and Done close the popup and return focus to the trigger.</li>
      <li>Both pickers announce the selected value through a hidden role="status" region (aria-live="polite") and the required-field error through role="alert" and aria-describedby on the trigger.</li>
      <li>Progress has role="progressbar" and computes aria-valuemin, aria-valuemax and aria-valuenow from its value and max. The value is clamped between 0 and max.</li>
      <li>Spinner has role="status" and an aria-label. Provide a meaningful label for the task that is running.</li>
      <li>Buttons, inputs and triggers show a visible focus ring through focus-visible utilities; disabled controls use the native disabled attribute and disabled styles.</li>
    </ul>
  </section>

  <section class="space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Author responsibilities</h2>
    <ul class="max-w-3xl list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted-foreground">
      <li>Give every icon-only button and trigger an aria-label or visible text. The Icon component hides decorative SVGs by default.</li>
      <li>Use Label components with for and a matching input id. A placeholder is not a label.</li>
      <li>Use aria-invalid and visible error text for validation errors. Do not rely on color alone.</li>
      <li>Use Alert Dialog for destructive confirmations, Dialog or Sheet for editable content, and Popover for short non-modal content.</li>
      <li>Keep tooltip text short. The tooltip does not replace the accessible name of its trigger.</li>
      <li>Test the final page with a keyboard and a screen reader. The library provides behavior primitives, but your labels, headings and surrounding markup determine the final result.</li>
    </ul>
  </section>',
];
