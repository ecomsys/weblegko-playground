<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Accordion shows a list of collapsible sections. Use it to group related content and let users open only the parts they need, for example FAQ items, settings sections or long descriptions. Each section can be opened by its trigger, and users can move between triggers with the arrow keys, Home and End.
  </p>

  <x-playground.example
    title="Basic accordion"
    description="Put Accordion Item, Accordion Trigger and Accordion Content inside Accordion. In single mode only one item is open at a time. The value prop sets the item that is open on first render."
    note="Triggers are buttons with aria-expanded and data-state. Content uses x-show and the accordion open/close animation. By default single mode is collapsible: clicking the open trigger closes it.">
    <x-slot:preview>
      <x-ui::accordion type="single" collapsible value="item-1" class="w-full max-w-md">
        <x-ui::accordion-item value="item-1">
          <x-ui::accordion-trigger>Is it accessible?</x-ui::accordion-trigger>
          <x-ui::accordion-content>Yes. It adheres to the WAI-ARIA design pattern.</x-ui::accordion-content>
        </x-ui::accordion-item>
        <x-ui::accordion-item value="item-2">
          <x-ui::accordion-trigger>Is it styled?</x-ui::accordion-trigger>
          <x-ui::accordion-content>Yes. It comes with default styles.</x-ui::accordion-content>
        </x-ui::accordion-item>
        <x-ui::accordion-item value="item-3">
          <x-ui::accordion-trigger>Is it animated?</x-ui::accordion-trigger>
          <x-ui::accordion-content>Yes. It is animated by default.</x-ui::accordion-content>
        </x-ui::accordion-item>
      </x-ui::accordion>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::accordion type="single" collapsible value="item-1" class="w-full max-w-md">
  <x-ui::accordion-item value="item-1">
    <x-ui::accordion-trigger>Is it accessible?</x-ui::accordion-trigger>
    <x-ui::accordion-content>Yes. It adheres to the WAI-ARIA design pattern.</x-ui::accordion-content>
  </x-ui::accordion-item>
  <x-ui::accordion-item value="item-2">
    <x-ui::accordion-trigger>Is it styled?</x-ui::accordion-trigger>
    <x-ui::accordion-content>Yes. It comes with default styles.</x-ui::accordion-content>
  </x-ui::accordion-item>
  <x-ui::accordion-item value="item-3">
    <x-ui::accordion-trigger>Is it animated?</x-ui::accordion-trigger>
    <x-ui::accordion-content>Yes. It is animated by default.</x-ui::accordion-content>
  </x-ui::accordion-item>
</x-ui::accordion>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Multiple open items"
    description="Set type to multiple to let several sections stay open at the same time. Pass an array to value when more than one item should be open initially."
    note="In multiple mode value accepts an array of item values. The event ui-accordion-change always carries the whole array of open values.">
    <x-slot:preview>
      <x-ui::accordion type="multiple" :value="['multi-1', 'multi-2']" class="w-full max-w-md">
        <x-ui::accordion-item value="multi-1">
          <x-ui::accordion-trigger>Multiple items open</x-ui::accordion-trigger>
          <x-ui::accordion-content>Several items can stay open at the same time.</x-ui::accordion-content>
        </x-ui::accordion-item>
        <x-ui::accordion-item value="multi-2">
          <x-ui::accordion-trigger>Second item</x-ui::accordion-trigger>
          <x-ui::accordion-content>Independent of the first one.</x-ui::accordion-content>
        </x-ui::accordion-item>
        <x-ui::accordion-item value="multi-3">
          <x-ui::accordion-trigger>Third item</x-ui::accordion-trigger>
          <x-ui::accordion-content>Open or close it without affecting the others.</x-ui::accordion-content>
        </x-ui::accordion-item>
      </x-ui::accordion>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::accordion type="multiple" :value="['multi-1', 'multi-2']" class="w-full max-w-md">
  <x-ui::accordion-item value="multi-1">
    <x-ui::accordion-trigger>Multiple items open</x-ui::accordion-trigger>
    <x-ui::accordion-content>Several items can stay open at the same time.</x-ui::accordion-content>
  </x-ui::accordion-item>
  <x-ui::accordion-item value="multi-2">
    <x-ui::accordion-trigger>Second item</x-ui::accordion-trigger>
    <x-ui::accordion-content>Independent of the first one.</x-ui::accordion-content>
  </x-ui::accordion-item>
  <x-ui::accordion-item value="multi-3">
    <x-ui::accordion-trigger>Third item</x-ui::accordion-trigger>
    <x-ui::accordion-content>Open or close it without affecting the others.</x-ui::accordion-content>
  </x-ui::accordion-item>
</x-ui::accordion>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Disabled trigger and non-collapsible mode"
    description="Add disabled to Accordion Trigger to make a section unavailable. Set collapsible to false in single mode if the open section must stay open until another section is selected."
    note="Disabled triggers are skipped by keyboard navigation (arrow keys, Home and End). Content is not rendered as an interactive control until the item is open.">
    <x-slot:preview>
      <div class="grid w-full max-w-md gap-6">
        <x-ui::accordion type="single" :collapsible="false" value="locked-1">
          <x-ui::accordion-item value="locked-1">
            <x-ui::accordion-trigger>Pinned item</x-ui::accordion-trigger>
            <x-ui::accordion-content>This item cannot be collapsed on its own while collapsible is false.</x-ui::accordion-content>
          </x-ui::accordion-item>
          <x-ui::accordion-item value="locked-2">
            <x-ui::accordion-trigger>Another item</x-ui::accordion-trigger>
            <x-ui::accordion-content>Selecting this item closes the pinned one.</x-ui::accordion-content>
          </x-ui::accordion-item>
        </x-ui::accordion>
        <x-ui::accordion type="single">
          <x-ui::accordion-item value="disabled-1">
            <x-ui::accordion-trigger disabled>Disabled section</x-ui::accordion-trigger>
            <x-ui::accordion-content>This content cannot be reached because the trigger is disabled.</x-ui::accordion-content>
          </x-ui::accordion-item>
          <x-ui::accordion-item value="disabled-2">
            <x-ui::accordion-trigger>Available section</x-ui::accordion-trigger>
            <x-ui::accordion-content>This section still opens and closes normally.</x-ui::accordion-content>
          </x-ui::accordion-item>
        </x-ui::accordion>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid w-full max-w-md gap-6">
  <x-ui::accordion type="single" :collapsible="false" value="locked-1">
    <x-ui::accordion-item value="locked-1">
      <x-ui::accordion-trigger>Pinned item</x-ui::accordion-trigger>
      <x-ui::accordion-content>This item cannot be collapsed on its own while collapsible is false.</x-ui::accordion-content>
    </x-ui::accordion-item>
    <x-ui::accordion-item value="locked-2">
      <x-ui::accordion-trigger>Another item</x-ui::accordion-trigger>
      <x-ui::accordion-content>Selecting this item closes the pinned one.</x-ui::accordion-content>
    </x-ui::accordion-item>
  </x-ui::accordion>
  <x-ui::accordion type="single">
    <x-ui::accordion-item value="disabled-1">
      <x-ui::accordion-trigger disabled>Disabled section</x-ui::accordion-trigger>
      <x-ui::accordion-content>This content cannot be reached because the trigger is disabled.</x-ui::accordion-content>
    </x-ui::accordion-item>
    <x-ui::accordion-item value="disabled-2">
      <x-ui::accordion-trigger>Available section</x-ui::accordion-trigger>
      <x-ui::accordion-content>This section still opens and closes normally.</x-ui::accordion-content>
    </x-ui::accordion-item>
  </x-ui::accordion>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Reaction on change and rich content"
    description="Listen to ui-accordion-change on an ancestor element to read the current open values. Accordion Content accepts any Blade markup, including links, lists and buttons."
    note="The event detail is { value: string[] } and bubbles from the Accordion root. Accordion state is internal: the value prop only sets the initial state, there is no separate controlled prop or setter.">
    <x-slot:preview>
      <div class="w-full max-w-md space-y-3" x-data="{ last: '' }" x-on:ui-accordion-change="last = $event.detail.value.length ? $event.detail.value.join(', ') : 'none'">
        <x-ui::accordion type="multiple" :value="['shipping', 'returns']">
          <x-ui::accordion-item value="shipping">
            <x-ui::accordion-trigger>Shipping</x-ui::accordion-trigger>
            <x-ui::accordion-content>
              <p>Orders are sent within 2 business days.</p>
              <a href="#">Read the delivery guide</a>
            </x-ui::accordion-content>
          </x-ui::accordion-item>
          <x-ui::accordion-item value="returns">
            <x-ui::accordion-trigger>Returns</x-ui::accordion-trigger>
            <x-ui::accordion-content>Items can be returned within 30 days.</x-ui::accordion-content>
          </x-ui::accordion-item>
        </x-ui::accordion>
        <p class="text-xs text-muted-foreground">Open values: <span class="font-mono" x-text="last || 'shipping, returns'"></span></p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="w-full max-w-md space-y-3" x-data="{ last: '' }" x-on:ui-accordion-change="last = $event.detail.value.length ? $event.detail.value.join(', ') : 'none'">
  <x-ui::accordion type="multiple" :value="['shipping', 'returns']">
    <x-ui::accordion-item value="shipping">
      <x-ui::accordion-trigger>Shipping</x-ui::accordion-trigger>
      <x-ui::accordion-content>
        <p>Orders are sent within 2 business days.</p>
        <a href="#">Read the delivery guide</a>
      </x-ui::accordion-content>
    </x-ui::accordion-item>
    <x-ui::accordion-item value="returns">
      <x-ui::accordion-trigger>Returns</x-ui::accordion-trigger>
      <x-ui::accordion-content>Items can be returned within 30 days.</x-ui::accordion-content>
    </x-ui::accordion-item>
  </x-ui::accordion>
  <p class="text-xs text-muted-foreground">Open values: <span class="font-mono" x-text="last || 'shipping, returns'"></span></p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::accordion',
    'description' => 'renders a list of collapsible sections.',
    'props' => [
      ['type', 'string', "'single'", "Single mode keeps one item open. Use 'multiple' to allow several open items."],
      ['collapsible', 'bool', 'true', 'In single mode, allows the open item to be closed by clicking it again.'],
      ['value', 'string|array|null', 'null', 'Item value (string) or array of values (multiple mode) that are open on first render.'],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [
      ['ui-accordion-change', '{ value: string[] }', 'Fires from the Accordion root when an item opens or closes. In single mode value contains zero or one entry.'],
    ],
    'slots' => [
      ['default', 'Accordion Item elements.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::accordion-item</code> — section wrapper; required prop <code>value</code> (string); attribute <code>data-value</code>.</li>
        <li><code>x-ui::accordion-trigger</code> — header button; prop <code>disabled</code>. Gets <code>aria-expanded</code>, <code>data-state=&quot;open|closed&quot;</code> and a rotating chevron icon.</li>
        <li><code>x-ui::accordion-content</code> — panel with <code>x-show</code> and open/close animation; accepts any markup in the default slot.</li>
      </ul>
      <p class="mt-2">A11y and keyboard: triggers are native buttons, so Enter and Space toggle them. Inside the accordion ArrowUp and ArrowDown move focus between enabled triggers, Home and End jump to the first and last trigger; disabled triggers are skipped. State is internal after first render: <code>value</code> only sets the initial open items and there is no external setter or two-way binding. Use the <code>ui-accordion-change</code> event to observe changes. Hidden content stays in the DOM with <code>display: none</code> and is not focusable while closed.</p>',
  ])
</div>
