<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Dialog is a modal window built from a trigger, a teleported content panel and an overlay. It closes on Escape, backdrop click or the close button, keeps focus inside the panel while open, prevents page scroll and returns focus to the trigger on close.
  </p>

  <x-playground.example
    title="Basic dialog"
    description="Put Dialog Trigger and Dialog Content inside Dialog. Dialog Content moves to the body with a teleport, so it is not clipped by parent overflow. On open, focus goes to the first focusable element (or the [autofocus] element); Tab and Shift+Tab stay inside the panel; Escape and a click on the overlay close it."
    note="The trigger has aria-haspopup=&quot;dialog&quot; and aria-expanded; the content has role=&quot;dialog&quot;, aria-modal=&quot;true&quot;, data-state open/closed and tabindex=&quot;-1&quot;. The overlay has data-state too. The default close button is controlled by show-close on Dialog Content.">
    <x-slot:preview>
      <x-ui::dialog>
        <x-ui::dialog-trigger>Edit profile</x-ui::dialog-trigger>
        <x-ui::dialog-content>
          <x-ui::dialog-header>
            <x-ui::dialog-title>Edit profile</x-ui::dialog-title>
            <x-ui::dialog-description>Make changes to your profile here. Click save when you are done.</x-ui::dialog-description>
          </x-ui::dialog-header>
          <x-ui::input name="name" placeholder="Your name" value="Ada Lovelace" />
          <x-ui::dialog-footer>
            <x-ui::dialog-close>Cancel</x-ui::dialog-close>
            <x-ui::button>Save changes</x-ui::button>
          </x-ui::dialog-footer>
        </x-ui::dialog-content>
      </x-ui::dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dialog>
  <x-ui::dialog-trigger>Edit profile</x-ui::dialog-trigger>
  <x-ui::dialog-content>
    <x-ui::dialog-header>
      <x-ui::dialog-title>Edit profile</x-ui::dialog-title>
      <x-ui::dialog-description>Make changes to your profile here. Click save when you are done.</x-ui::dialog-description>
    </x-ui::dialog-header>
    <x-ui::input name="name" placeholder="Your name" value="Ada Lovelace" />
    <x-ui::dialog-footer>
      <x-ui::dialog-close>Cancel</x-ui::dialog-close>
      <x-ui::button>Save changes</x-ui::button>
    </x-ui::dialog-footer>
  </x-ui::dialog-content>
</x-ui::dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="No close button and no backdrop close"
    description="Set show-close to false on Dialog Content to remove the corner X button. Set close-on-backdrop to false on Dialog to keep the dialog open when the overlay is clicked. Escape still closes the dialog; use Dialog Close or a button with hide() to close it."
    >
    <x-slot:preview>
      <x-ui::dialog :close-on-backdrop="false">
        <x-ui::dialog-trigger>Open persistent dialog</x-ui::dialog-trigger>
        <x-ui::dialog-content :show-close="false">
          <x-ui::dialog-header>
            <x-ui::dialog-title>Terms of service</x-ui::dialog-title>
            <x-ui::dialog-description>This dialog does not close on backdrop click.</x-ui::dialog-description>
          </x-ui::dialog-header>
          <p class="text-sm text-muted-foreground">Click Cancel or press Escape to close.</p>
          <x-ui::dialog-footer>
            <x-ui::dialog-close>Cancel</x-ui::dialog-close>
            <x-ui::button x-on:click="hide()">Accept</x-ui::button>
          </x-ui::dialog-footer>
        </x-ui::dialog-content>
      </x-ui::dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dialog :close-on-backdrop="false">
  <x-ui::dialog-trigger>Open persistent dialog</x-ui::dialog-trigger>
  <x-ui::dialog-content :show-close="false">
    <x-ui::dialog-header>
      <x-ui::dialog-title>Terms of service</x-ui::dialog-title>
      <x-ui::dialog-description>This dialog does not close on backdrop click.</x-ui::dialog-description>
    </x-ui::dialog-header>
    <p class="text-sm text-muted-foreground">Click Cancel or press Escape to close.</p>
    <x-ui::dialog-footer>
      <x-ui::dialog-close>Cancel</x-ui::dialog-close>
      <x-ui::button x-on:click="hide()">Accept</x-ui::button>
    </x-ui::dialog-footer>
  </x-ui::dialog-content>
</x-ui::dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Wider dialog with scrolling content"
    description="Add width classes to Dialog Content, for example sm:max-w-lg, to change the panel width. Put long content in a scroll container to keep the header and footer visible on small screens."
    >
    <x-slot:preview>
      <x-ui::dialog>
        <x-ui::dialog-trigger>Read changelog</x-ui::dialog-trigger>
        <x-ui::dialog-content class="sm:max-w-lg">
          <x-ui::dialog-header>
            <x-ui::dialog-title>Changelog</x-ui::dialog-title>
            <x-ui::dialog-description>Recent changes in this release.</x-ui::dialog-description>
          </x-ui::dialog-header>
          <div class="max-h-64 space-y-3 overflow-y-auto pr-1 text-sm">
            <p><strong>Version 2.4.</strong> Added the new form components, improved keyboard support for sliders and fixed focus trapping in dialogs.</p>
            <p><strong>Version 2.3.</strong> Reworked the select menu with groups, labels and type-ahead.</p>
            <p><strong>Version 2.2.</strong> Added calendar, date picker and questionnaire components.</p>
            <p><strong>Version 2.1.</strong> Added tooltips, hover cards and popovers with Escape handling.</p>
            <p><strong>Version 2.0.</strong> New visual style based on rem tokens and full dark theme support.</p>
          </div>
          <x-ui::dialog-footer>
            <x-ui::dialog-close>Close</x-ui::dialog-close>
          </x-ui::dialog-footer>
        </x-ui::dialog-content>
      </x-ui::dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dialog>
  <x-ui::dialog-trigger>Read changelog</x-ui::dialog-trigger>
  <x-ui::dialog-content class="sm:max-w-lg">
    <x-ui::dialog-header>
      <x-ui::dialog-title>Changelog</x-ui::dialog-title>
      <x-ui::dialog-description>Recent changes in this release.</x-ui::dialog-description>
    </x-ui::dialog-header>
    <div class="max-h-64 space-y-3 overflow-y-auto pr-1 text-sm">
      <p>Long scrollable content goes here.</p>
    </div>
    <x-ui::dialog-footer>
      <x-ui::dialog-close>Close</x-ui::dialog-close>
    </x-ui::dialog-footer>
  </x-ui::dialog-content>
</x-ui::dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Custom close button"
    description="Use Dialog Close anywhere inside the dialog scope to render a button that calls hide(). Pass your own classes or content to match the design."
    >
    <x-slot:preview>
      <x-ui::dialog>
        <x-ui::dialog-trigger>Show details</x-ui::dialog-trigger>
        <x-ui::dialog-content>
          <x-ui::dialog-header>
            <x-ui::dialog-title>Delete draft</x-ui::dialog-title>
            <x-ui::dialog-description>This action cannot be undone.</x-ui::dialog-description>
          </x-ui::dialog-header>
          <p class="text-sm text-muted-foreground">The draft and its comments will be removed permanently.</p>
          <x-ui::dialog-footer>
            <x-ui::dialog-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Keep draft</x-ui::dialog-close>
            <x-ui::button variant="destructive" x-on:click="hide()">Delete</x-ui::button>
          </x-ui::dialog-footer>
        </x-ui::dialog-content>
      </x-ui::dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::dialog>
  <x-ui::dialog-trigger>Show details</x-ui::dialog-trigger>
  <x-ui::dialog-content>
    <x-ui::dialog-header>
      <x-ui::dialog-title>Delete draft</x-ui::dialog-title>
      <x-ui::dialog-description>This action cannot be undone.</x-ui::dialog-description>
    </x-ui::dialog-header>
    <p class="text-sm text-muted-foreground">The draft and its comments will be removed permanently.</p>
    <x-ui::dialog-footer>
      <x-ui::dialog-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Keep draft</x-ui::dialog-close>
      <x-ui::button variant="destructive" x-on:click="hide()">Delete</x-ui::button>
    </x-ui::dialog-footer>
  </x-ui::dialog-content>
</x-ui::dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::dialog',
    'description' => 'renders a modal dialog with an overlay, a teleported content panel and focus management.',
    'props' => [
      ['open', 'bool', 'false', 'Initial open state.'],
      ['closeOnBackdrop', 'bool', 'true', 'Close the dialog on overlay click.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Dialog Trigger and Dialog Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::dialog-trigger</code> — opens the dialog; prop <code>disabled</code>; attribute <code>aria-expanded</code> is bound to the state.</li>
        <li><code>x-ui::dialog-content</code> — teleported panel; prop <code>showClose</code> (default true). Add width classes such as <code>sm:max-w-lg</code>.</li>
        <li><code>x-ui::dialog-header</code>, <code>x-ui::dialog-title</code>, <code>x-ui::dialog-description</code>, <code>x-ui::dialog-footer</code> — layout parts.</li>
        <li><code>x-ui::dialog-close</code> — button that closes the dialog.</li>
      </ul>
      <p class="mt-2">Behavior: on open, body scroll is locked, focus moves to <code>[autofocus]</code> or the first focusable element in the content; Tab/Shift+Tab are trapped; Escape and backdrop click close (unless <code>closeOnBackdrop</code> is false); focus returns to the previously focused element. Use <code>hide()</code> or <code>show($event)</code> in Alpine expressions to control it. Dialogs can be nested; each instance has its own state.</p>',
  ])
</div>
