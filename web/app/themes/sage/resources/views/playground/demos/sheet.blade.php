<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Sheet is a modal panel attached to the edge of the screen. It shares the dialog behavior: teleported content, overlay, scroll lock, focus trap, Escape and backdrop close. Choose the edge with the side prop.
  </p>

  <x-playground.example
    title="Basic sheet"
    description="Put Sheet Trigger and Sheet Content inside Sheet. The default side is right. On open, focus moves into the panel; Escape, overlay click or the close button closes it; focus returns to the trigger."
    note="The trigger has aria-haspopup=&quot;dialog&quot; and aria-expanded; the panel has role=&quot;dialog&quot;, aria-modal=&quot;true&quot;, data-side and data-state. Overlay and panel are teleported to body.">
    <x-slot:preview>
      <x-ui::sheet>
        <x-ui::sheet-trigger>Open sheet</x-ui::sheet-trigger>
        <x-ui::sheet-content>
          <x-ui::sheet-header>
            <x-ui::sheet-title>Project settings</x-ui::sheet-title>
            <x-ui::sheet-description>Manage the project name and visibility.</x-ui::sheet-description>
          </x-ui::sheet-header>
          <div class="flex-1 space-y-4 overflow-y-auto px-4 text-sm">
            <x-ui::field>
              <x-ui::field-label for="demo-sheet-name">Name</x-ui::field-label>
              <x-ui::input id="demo-sheet-name" value="Weblegko UI" />
            </x-ui::field>
            <p class="text-muted-foreground">This panel is attached to the right edge and fills the height of the screen.</p>
          </div>
          <x-ui::sheet-footer>
            <x-ui::sheet-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Close</x-ui::sheet-close>
            <x-ui::button x-on:click="hide()">Save</x-ui::button>
          </x-ui::sheet-footer>
        </x-ui::sheet-content>
      </x-ui::sheet>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::sheet>
  <x-ui::sheet-trigger>Open sheet</x-ui::sheet-trigger>
  <x-ui::sheet-content>
    <x-ui::sheet-header>
      <x-ui::sheet-title>Project settings</x-ui::sheet-title>
      <x-ui::sheet-description>Manage the project name and visibility.</x-ui::sheet-description>
    </x-ui::sheet-header>
    <div class="flex-1 space-y-4 overflow-y-auto px-4 text-sm">
      <x-ui::field>
        <x-ui::field-label for="demo-sheet-name">Name</x-ui::field-label>
        <x-ui::input id="demo-sheet-name" value="Weblegko UI" />
      </x-ui::field>
      <p class="text-muted-foreground">This panel is attached to the right edge and fills the height of the screen.</p>
    </div>
    <x-ui::sheet-footer>
      <x-ui::sheet-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Close</x-ui::sheet-close>
      <x-ui::button x-on:click="hide()">Save</x-ui::button>
    </x-ui::sheet-footer>
  </x-ui::sheet-content>
</x-ui::sheet>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="All four sides"
    description="Set side to right (default), left, top or bottom. Left and right sheets fill the height; top and bottom sheets fill the width. Each sheet has its own state and can be opened independently."
    >
    <x-slot:preview>
      <div class="flex flex-wrap gap-2">
        @foreach ([['right', 'Right'], ['left', 'Left'], ['top', 'Top'], ['bottom', 'Bottom']] as [$side, $label])
          <x-ui::sheet>
            <x-ui::sheet-trigger>{{ $label }} sheet</x-ui::sheet-trigger>
            <x-ui::sheet-content :side="$side">
              <x-ui::sheet-header>
                <x-ui::sheet-title>{{ $label }} sheet</x-ui::sheet-title>
                <x-ui::sheet-description>This panel is attached to the {{ strtolower($label) }} edge.</x-ui::sheet-description>
              </x-ui::sheet-header>
              <div class="flex-1 p-4 text-sm text-muted-foreground">Content for the {{ strtolower($label) }} side.</div>
              <x-ui::sheet-footer>
                <x-ui::sheet-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Close</x-ui::sheet-close>
              </x-ui::sheet-footer>
            </x-ui::sheet-content>
          </x-ui::sheet>
        @endforeach
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::sheet>
  <x-ui::sheet-trigger>Right sheet</x-ui::sheet-trigger>
  <x-ui::sheet-content side="right">
    <x-ui::sheet-header>
      <x-ui::sheet-title>Right sheet</x-ui::sheet-title>
      <x-ui::sheet-description>This panel is attached to the right edge.</x-ui::sheet-description>
    </x-ui::sheet-header>
    <div class="flex-1 p-4 text-sm text-muted-foreground">Content for the right side.</div>
    <x-ui::sheet-footer>
      <x-ui::sheet-close>Close</x-ui::sheet-close>
    </x-ui::sheet-footer>
  </x-ui::sheet-content>
</x-ui::sheet>

<!-- Use side="left", side="top" or side="bottom" the same way. -->
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Sheet without corner close button"
    description="Set show-close to false on Sheet Content to hide the corner X button. The footer still has your own close controls."
    >
    <x-slot:preview>
      <x-ui::sheet>
        <x-ui::sheet-trigger>Open form sheet</x-ui::sheet-trigger>
        <x-ui::sheet-content :show-close="false">
          <x-ui::sheet-header>
            <x-ui::sheet-title>New team member</x-ui::sheet-title>
            <x-ui::sheet-description>Invite a colleague to this workspace.</x-ui::sheet-description>
          </x-ui::sheet-header>
          <div class="flex-1 space-y-4 overflow-y-auto px-4">
            <x-ui::field>
              <x-ui::field-label for="demo-sheet-email">Email</x-ui::field-label>
              <x-ui::input id="demo-sheet-email" type="email" placeholder="name@example.com" />
            </x-ui::field>
            <x-ui::field>
              <x-ui::field-label for="demo-sheet-role">Role</x-ui::field-label>
              <x-ui::native-select id="demo-sheet-role" class="w-full">
                <x-ui::native-select-option value="member">Member</x-ui::native-select-option>
                <x-ui::native-select-option value="admin">Admin</x-ui::native-select-option>
              </x-ui::native-select>
            </x-ui::field>
          </div>
          <x-ui::sheet-footer>
            <x-ui::sheet-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Cancel</x-ui::sheet-close>
            <x-ui::button x-on:click="hide()">Send invite</x-ui::button>
          </x-ui::sheet-footer>
        </x-ui::sheet-content>
      </x-ui::sheet>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::sheet>
  <x-ui::sheet-trigger>Open form sheet</x-ui::sheet-trigger>
  <x-ui::sheet-content :show-close="false">
    <x-ui::sheet-header>
      <x-ui::sheet-title>New team member</x-ui::sheet-title>
      <x-ui::sheet-description>Invite a colleague to this workspace.</x-ui::sheet-description>
    </x-ui::sheet-header>
    <div class="flex-1 space-y-4 overflow-y-auto px-4">
      <x-ui::field>
        <x-ui::field-label for="demo-sheet-email">Email</x-ui::field-label>
        <x-ui::input id="demo-sheet-email" type="email" placeholder="name@example.com" />
      </x-ui::field>
      <x-ui::field>
        <x-ui::field-label for="demo-sheet-role">Role</x-ui::field-label>
        <x-ui::native-select id="demo-sheet-role" class="w-full">
          <x-ui::native-select-option value="member">Member</x-ui::native-select-option>
          <x-ui::native-select-option value="admin">Admin</x-ui::native-select-option>
        </x-ui::native-select>
      </x-ui::field>
    </div>
    <x-ui::sheet-footer>
      <x-ui::sheet-close>Cancel</x-ui::sheet-close>
      <x-ui::button x-on:click="hide()">Send invite</x-ui::button>
    </x-ui::sheet-footer>
  </x-ui::sheet-content>
</x-ui::sheet>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::sheet',
    'description' => 'renders a side panel modal with teleported overlay and focus management.',
    'props' => [
      ['open', 'bool', 'false', 'Initial open state.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Sheet Trigger and Sheet Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::sheet-trigger</code> — opens the sheet; prop <code>disabled</code>.</li>
        <li><code>x-ui::sheet-content</code> — teleported panel; props <code>side</code> (<code>right</code> default, <code>left</code>, <code>top</code>, <code>bottom</code>) and <code>showClose</code> (default true).</li>
        <li><code>x-ui::sheet-header</code>, <code>x-ui::sheet-title</code>, <code>x-ui::sheet-description</code>, <code>x-ui::sheet-footer</code> — layout parts.</li>
        <li><code>x-ui::sheet-close</code> — button that closes the sheet.</li>
      </ul>
      <p class="mt-2">Behavior matches Dialog: body scroll lock, focus move to the first focusable element, Tab trap, Escape and backdrop close, focus restore to the trigger. Closed with <code>hide()</code>; opened with the trigger or <code>show($event)</code>. Left and right sheets are <code>w-3/4</code> up to <code>sm:max-w-sm</code>; top and bottom sheets fill the width.</p>',
  ])
</div>
