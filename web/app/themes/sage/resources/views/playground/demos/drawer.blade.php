<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Drawer is a modal panel that slides in from an edge of the screen. It behaves like a dialog (teleported content, overlay, scroll lock, focus trap, Escape and backdrop close) and adds a drag handle for touch and mouse dismissal.
  </p>

  <x-playground.example
    title="Basic drawer"
    description="Put Drawer Trigger and Drawer Content inside Drawer. The default direction is bottom, so the panel slides up from the bottom edge. On open, focus moves into the panel; Escape, overlay click and the close button close it; focus returns to the trigger."
    note="The trigger has aria-haspopup=&quot;dialog&quot; and aria-expanded; the panel has role=&quot;dialog&quot;, aria-modal=&quot;true&quot;, data-vaul-drawer-direction and data-state. The handle is rendered by default and supports pointer drag.">
    <x-slot:preview>
      <x-ui::drawer>
        <x-ui::drawer-trigger>Open drawer</x-ui::drawer-trigger>
        <x-ui::drawer-content>
          <x-ui::drawer-header>
            <x-ui::drawer-title>Move goals</x-ui::drawer-title>
            <x-ui::drawer-description>Set your daily activity goal.</x-ui::drawer-description>
          </x-ui::drawer-header>
          <div class="grid gap-2 px-4">
            <x-ui::label for="demo-drawer-goal">Goal</x-ui::label>
            <x-ui::input id="demo-drawer-goal" placeholder="10000 steps" />
          </div>
          <x-ui::drawer-footer>
            <x-ui::button>Submit</x-ui::button>
            <x-ui::drawer-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border bg-background px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Cancel</x-ui::drawer-close>
          </x-ui::drawer-footer>
        </x-ui::drawer-content>
      </x-ui::drawer>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::drawer>
  <x-ui::drawer-trigger>Open drawer</x-ui::drawer-trigger>
  <x-ui::drawer-content>
    <x-ui::drawer-header>
      <x-ui::drawer-title>Move goals</x-ui::drawer-title>
      <x-ui::drawer-description>Set your daily activity goal.</x-ui::drawer-description>
    </x-ui::drawer-header>
    <div class="grid gap-2 px-4">
      <x-ui::label for="demo-drawer-goal">Goal</x-ui::label>
      <x-ui::input id="demo-drawer-goal" placeholder="10000 steps" />
    </div>
    <x-ui::drawer-footer>
      <x-ui::button>Submit</x-ui::button>
      <x-ui::drawer-close>Cancel</x-ui::drawer-close>
    </x-ui::drawer-footer>
  </x-ui::drawer-content>
</x-ui::drawer>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="All four directions"
    description="Set direction to top, right, bottom or left on Drawer Content. Left and right drawers fill the height; top and bottom drawers fill the width. Each drawer has its own state and can be opened independently."
    >
    <x-slot:preview>
      <div class="flex flex-wrap gap-2">
        @foreach (['top' => 'Top', 'right' => 'Right', 'bottom' => 'Bottom', 'left' => 'Left'] as $direction => $label)
          <x-ui::drawer>
            <x-ui::drawer-trigger>{{ $label }} drawer</x-ui::drawer-trigger>
            <x-ui::drawer-content :direction="$direction">
              <x-ui::drawer-header>
                <x-ui::drawer-title>{{ $label }} drawer</x-ui::drawer-title>
                <x-ui::drawer-description>Drag the handle toward the edge, click the backdrop, or press Escape to close.</x-ui::drawer-description>
              </x-ui::drawer-header>
              <div class="grid gap-2 px-4">
                <x-ui::label for="demo-drawer-{{ $direction }}">Focusable element</x-ui::label>
                <x-ui::input id="demo-drawer-{{ $direction }}" placeholder="Type here" />
              </div>
              <x-ui::drawer-footer>
                <x-ui::button>Submit</x-ui::button>
                <x-ui::drawer-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border bg-background px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Cancel</x-ui::drawer-close>
              </x-ui::drawer-footer>
            </x-ui::drawer-content>
          </x-ui::drawer>
        @endforeach
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::drawer>
  <x-ui::drawer-trigger>Bottom drawer</x-ui::drawer-trigger>
  <x-ui::drawer-content direction="bottom">
    <x-ui::drawer-header>
      <x-ui::drawer-title>Bottom drawer</x-ui::drawer-title>
      <x-ui::drawer-description>Drag the handle toward the edge to close.</x-ui::drawer-description>
    </x-ui::drawer-header>
    <div class="grid gap-2 px-4">
      <x-ui::label for="demo-drawer-bottom">Focusable element</x-ui::label>
      <x-ui::input id="demo-drawer-bottom" placeholder="Type here" />
    </div>
    <x-ui::drawer-footer>
      <x-ui::button>Submit</x-ui::button>
      <x-ui::drawer-close>Cancel</x-ui::drawer-close>
    </x-ui::drawer-footer>
  </x-ui::drawer-content>
</x-ui::drawer>

<!-- Use direction="top", direction="left" or direction="right" the same way. -->
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Drawer without handle"
    description="Set handle to false on Drawer Content to hide the drag handle. The drawer still closes on Escape, backdrop click and the close button; use this for forms where dragging should not dismiss it."
    >
    <x-slot:preview>
      <x-ui::drawer>
        <x-ui::drawer-trigger>Open form drawer</x-ui::drawer-trigger>
        <x-ui::drawer-content :handle="false">
          <x-ui::drawer-header>
            <x-ui::drawer-title>New message</x-ui::drawer-title>
            <x-ui::drawer-description>Write a short message to your team.</x-ui::drawer-description>
          </x-ui::drawer-header>
          <div class="grid gap-3 px-4">
            <x-ui::field>
              <x-ui::field-label for="demo-drawer-to">To</x-ui::field-label>
              <x-ui::input id="demo-drawer-to" placeholder="team@example.com" />
            </x-ui::field>
            <x-ui::field>
              <x-ui::field-label for="demo-drawer-body">Message</x-ui::field-label>
              <x-ui::textarea id="demo-drawer-body" placeholder="Hello..." />
            </x-ui::field>
          </div>
          <x-ui::drawer-footer>
            <x-ui::drawer-close class="inline-flex h-8 items-center justify-center rounded-lg border border-border bg-background px-2.5 text-sm font-medium hover:bg-muted focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50">Cancel</x-ui::drawer-close>
            <x-ui::button x-on:click="hide()">Send</x-ui::button>
          </x-ui::drawer-footer>
        </x-ui::drawer-content>
      </x-ui::drawer>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::drawer>
  <x-ui::drawer-trigger>Open form drawer</x-ui::drawer-trigger>
  <x-ui::drawer-content :handle="false">
    <x-ui::drawer-header>
      <x-ui::drawer-title>New message</x-ui::drawer-title>
      <x-ui::drawer-description>Write a short message to your team.</x-ui::drawer-description>
    </x-ui::drawer-header>
    <div class="grid gap-3 px-4">
      <x-ui::field>
        <x-ui::field-label for="demo-drawer-to">To</x-ui::field-label>
        <x-ui::input id="demo-drawer-to" placeholder="team@example.com" />
      </x-ui::field>
      <x-ui::field>
        <x-ui::field-label for="demo-drawer-body">Message</x-ui::field-label>
        <x-ui::textarea id="demo-drawer-body" placeholder="Hello..." />
      </x-ui::field>
    </div>
    <x-ui::drawer-footer>
      <x-ui::drawer-close>Cancel</x-ui::drawer-close>
      <x-ui::button x-on:click="hide()">Send</x-ui::button>
    </x-ui::drawer-footer>
  </x-ui::drawer-content>
</x-ui::drawer>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::drawer',
    'description' => 'renders a modal drawer that slides in from an edge of the screen.',
    'props' => [
      ['open', 'bool', 'false', 'Initial open state.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Drawer Trigger and Drawer Content.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::drawer-trigger</code> — opens the drawer; prop <code>disabled</code>; attribute <code>aria-expanded</code> is bound to the state.</li>
        <li><code>x-ui::drawer-content</code> — teleported panel; props <code>direction</code> (<code>bottom</code> default, <code>top</code>, <code>left</code>, <code>right</code>) and <code>handle</code> (default true).</li>
        <li><code>x-ui::drawer-header</code>, <code>x-ui::drawer-title</code>, <code>x-ui::drawer-description</code>, <code>x-ui::drawer-footer</code> — layout parts.</li>
        <li><code>x-ui::drawer-close</code> — button that closes the drawer.</li>
      </ul>
      <p class="mt-2">Behavior matches Dialog: body scroll lock, focus move to the first focusable element, Tab trap, Escape and backdrop close, focus restore to the trigger. The handle supports pointer drag to dismiss when the dragged distance exceeds a threshold. Use <code>hide()</code> in Alpine expressions to close it from your own code. Top and bottom drawers fill the width; left and right drawers fill the height and are <code>w-3/4</code> up to <code>sm:max-w-sm</code>.</p>',
  ])
</div>
