<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Alert Dialog asks the user to confirm a destructive or important action. It is a modal like Dialog, but it does not close when the overlay is clicked and it does not close on Escape. The user must pick an action or cancel.
  </p>

  <x-playground.example
    title="Confirm deletion"
    description="Alert Dialog Action closes the dialog by default; Alert Dialog Cancel does the same and is styled as an outline button. Clicking the overlay or pressing Escape keeps the dialog open."
    note="The trigger has aria-haspopup=&quot;dialog&quot; and aria-expanded. The panel has role=&quot;alertdialog&quot;, aria-modal=&quot;true&quot; and data-state. Because the panel is modal, focus is trapped inside and body scroll is locked, as in Dialog.">
    <x-slot:preview>
      <x-ui::alert-dialog>
        <x-ui::alert-dialog-trigger>Delete project</x-ui::alert-dialog-trigger>
        <x-ui::alert-dialog-content>
          <x-ui::alert-dialog-header>
            <x-ui::alert-dialog-title>Are you absolutely sure?</x-ui::alert-dialog-title>
            <x-ui::alert-dialog-description>This action cannot be undone. This will permanently delete the project and remove all data from our servers.</x-ui::alert-dialog-description>
          </x-ui::alert-dialog-header>
          <x-ui::alert-dialog-footer>
            <x-ui::alert-dialog-cancel>Cancel</x-ui::alert-dialog-cancel>
            <x-ui::alert-dialog-action>Delete project</x-ui::alert-dialog-action>
          </x-ui::alert-dialog-footer>
        </x-ui::alert-dialog-content>
      </x-ui::alert-dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::alert-dialog>
  <x-ui::alert-dialog-trigger>Delete project</x-ui::alert-dialog-trigger>
  <x-ui::alert-dialog-content>
    <x-ui::alert-dialog-header>
      <x-ui::alert-dialog-title>Are you absolutely sure?</x-ui::alert-dialog-title>
      <x-ui::alert-dialog-description>This action cannot be undone. This will permanently delete the project and remove all data from our servers.</x-ui::alert-dialog-description>
    </x-ui::alert-dialog-header>
    <x-ui::alert-dialog-footer>
      <x-ui::alert-dialog-cancel>Cancel</x-ui::alert-dialog-cancel>
      <x-ui::alert-dialog-action>Delete project</x-ui::alert-dialog-action>
    </x-ui::alert-dialog-footer>
  </x-ui::alert-dialog-content>
</x-ui::alert-dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Small dialog and custom actions"
    description="Set size to sm on Alert Dialog Content for a compact layout. Action and Cancel accept any slot content and classes, so you can use your own button styling."
    >
    <x-slot:preview>
      <x-ui::alert-dialog>
        <x-ui::alert-dialog-trigger>Discard changes</x-ui::alert-dialog-trigger>
        <x-ui::alert-dialog-content size="sm">
          <x-ui::alert-dialog-header>
            <x-ui::alert-dialog-title>Discard unsaved changes?</x-ui::alert-dialog-title>
            <x-ui::alert-dialog-description>Your edits will be lost if you leave this page.</x-ui::alert-dialog-description>
          </x-ui::alert-dialog-header>
          <x-ui::alert-dialog-footer>
            <x-ui::alert-dialog-cancel>Stay here</x-ui::alert-dialog-cancel>
            <x-ui::alert-dialog-action class="bg-destructive text-white hover:bg-destructive/90">Discard</x-ui::alert-dialog-action>
          </x-ui::alert-dialog-footer>
        </x-ui::alert-dialog-content>
      </x-ui::alert-dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::alert-dialog>
  <x-ui::alert-dialog-trigger>Discard changes</x-ui::alert-dialog-trigger>
  <x-ui::alert-dialog-content size="sm">
    <x-ui::alert-dialog-header>
      <x-ui::alert-dialog-title>Discard unsaved changes?</x-ui::alert-dialog-title>
      <x-ui::alert-dialog-description>Your edits will be lost if you leave this page.</x-ui::alert-dialog-description>
    </x-ui::alert-dialog-header>
    <x-ui::alert-dialog-footer>
      <x-ui::alert-dialog-cancel>Stay here</x-ui::alert-dialog-cancel>
      <x-ui::alert-dialog-action class="bg-destructive text-white hover:bg-destructive/90">Discard</x-ui::alert-dialog-action>
    </x-ui::alert-dialog-footer>
  </x-ui::alert-dialog-content>
</x-ui::alert-dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Keep the dialog open on action"
    description="Set close to false on Alert Dialog Action or Cancel when you need to keep the dialog open, for example while a request is running. Then close it from your own code with hide()."
    note="With <code>close=false</code> the button does not call <code>hide()</code>; add your own <code>x-on:click</code> or Alpine logic and call <code>hide()</code> when the work finishes.">
    <x-slot:preview>
      <x-ui::alert-dialog>
        <x-ui::alert-dialog-trigger>Show async confirmation</x-ui::alert-dialog-trigger>
        <x-ui::alert-dialog-content>
          <x-ui::alert-dialog-header>
            <x-ui::alert-dialog-title>Publish this version?</x-ui::alert-dialog-title>
            <x-ui::alert-dialog-description>Visitors will see it immediately after publishing.</x-ui::alert-dialog-description>
          </x-ui::alert-dialog-header>
          <x-ui::alert-dialog-footer>
            <x-ui::alert-dialog-cancel>Cancel</x-ui::alert-dialog-cancel>
            <x-ui::alert-dialog-action :close="false" x-on:click="hide()">Publish now</x-ui::alert-dialog-action>
          </x-ui::alert-dialog-footer>
        </x-ui::alert-dialog-content>
      </x-ui::alert-dialog>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::alert-dialog>
  <x-ui::alert-dialog-trigger>Show async confirmation</x-ui::alert-dialog-trigger>
  <x-ui::alert-dialog-content>
    <x-ui::alert-dialog-header>
      <x-ui::alert-dialog-title>Publish this version?</x-ui::alert-dialog-title>
      <x-ui::alert-dialog-description>Visitors will see it immediately after publishing.</x-ui::alert-dialog-description>
    </x-ui::alert-dialog-header>
    <x-ui::alert-dialog-footer>
      <x-ui::alert-dialog-cancel>Cancel</x-ui::alert-dialog-cancel>
      <x-ui::alert-dialog-action :close="false" x-on:click="hide()">Publish now</x-ui::alert-dialog-action>
    </x-ui::alert-dialog-footer>
  </x-ui::alert-dialog-content>
</x-ui::alert-dialog>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::alert-dialog',
    'description' => 'renders a confirmation dialog that requires an explicit action or cancel.',
    'props' => [
      ['open', 'bool', 'false', 'Initial open state.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Alert Dialog Trigger and Alert Dialog Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::alert-dialog-trigger</code> — opens the dialog; prop <code>disabled</code>.</li>
        <li><code>x-ui::alert-dialog-content</code> — teleported panel; prop <code>size</code> (<code>default</code>, <code>sm</code>).</li>
        <li><code>x-ui::alert-dialog-header</code>, <code>x-ui::alert-dialog-title</code>, <code>x-ui::alert-dialog-description</code>, <code>x-ui::alert-dialog-footer</code> — layout parts.</li>
        <li><code>x-ui::alert-dialog-action</code> — primary action button; prop <code>close</code> (default true).</li>
        <li><code>x-ui::alert-dialog-cancel</code> — outline cancel button; prop <code>close</code> (default true).</li>
      </ul>
      <p class="mt-2">Alert Dialog does not close on overlay click and does not close on Escape. Focus is trapped inside the panel, body scroll is locked and focus returns to the trigger after closing. Use <code>hide()</code> in Alpine expressions when you set <code>close=false</code>.</p>',
  ])
</div>
