<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    This page demonstrates the trace component family. The first example preserves the full original showcase; the second shows a compact variant. See the API Reference for props, slots and limitations.
  </p>

  <x-playground.example
    title="Full showcase"
    description="The original demonstration of all variants, sizes and states for this component."
    note="Preserved without changes. Use it as a reference for composition.">
    <x-slot:preview>
<div class="grid max-w-xl gap-8">
  <x-ui::trace>
    <x-ui::trace-line status="running">
      <x-ui::trace-icon><x-ui::icon name="loader" /></x-ui::trace-icon>
      <x-ui::trace-title>Searching documentation</x-ui::trace-title>
      <x-ui::trace-description>1.2s</x-ui::trace-description>
    </x-ui::trace-line>

    <x-ui::trace-line status="pending">
      <x-ui::trace-icon><x-ui::icon name="loader" /></x-ui::trace-icon>
      <x-ui::trace-title>Waiting for tool approval</x-ui::trace-title>
    </x-ui::trace-line>

    <x-ui::trace-line status="error">
      <x-ui::trace-icon><x-ui::icon name="alert" /></x-ui::trace-icon>
      <x-ui::trace-title>Request timed out</x-ui::trace-title>
      <x-ui::trace-description>30s</x-ui::trace-description>
    </x-ui::trace-line>

    <x-ui::trace-collapsible>
      <x-ui::trace-collapsible-trigger>
        <x-ui::trace-line>
          <x-ui::trace-icon><x-ui::icon name="box" /></x-ui::trace-icon>
          <x-ui::trace-title>Read 3 files</x-ui::trace-title>
          <x-ui::trace-description>0.8s</x-ui::trace-description>
        </x-ui::trace-line>
      </x-ui::trace-collapsible-trigger>
      <x-ui::trace-collapsible-content>
        <div class="grid gap-1.5 text-sm">
          <div class="font-mono text-xs">resources/views/components/trace.blade.php</div>
          <div class="font-mono text-xs">resources/views/components/trace-line.blade.php</div>
          <div class="font-mono text-xs">resources/js/components/questionnaire.js</div>
        </div>
      </x-ui::trace-collapsible-content>
    </x-ui::trace-collapsible>
  </x-ui::trace>

  <x-ui::trace>
    <x-ui::trace-collapsible :open="true">
      <x-ui::trace-collapsible-trigger>
        <x-ui::trace-line>
          <x-ui::trace-icon><x-ui::icon name="box" /></x-ui::trace-icon>
          <x-ui::trace-title>Terminal output</x-ui::trace-title>
        </x-ui::trace-line>
      </x-ui::trace-collapsible-trigger>
      <x-ui::trace-collapsible-content>
        <x-ui::code-block size="sm">
          <x-ui::code-block-content code="$ composer install
Done in 2.8s" wrap />
        </x-ui::code-block>
      </x-ui::trace-collapsible-content>
    </x-ui::trace-collapsible>
  </x-ui::trace>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-xl gap-8">
  <x-ui::trace>
    <x-ui::trace-line status="running">
      <x-ui::trace-icon><x-ui::icon name="loader" /></x-ui::trace-icon>
      <x-ui::trace-title>Searching documentation</x-ui::trace-title>
      <x-ui::trace-description>1.2s</x-ui::trace-description>
    </x-ui::trace-line>

    <x-ui::trace-line status="pending">
      <x-ui::trace-icon><x-ui::icon name="loader" /></x-ui::trace-icon>
      <x-ui::trace-title>Waiting for tool approval</x-ui::trace-title>
    </x-ui::trace-line>

    <x-ui::trace-line status="error">
      <x-ui::trace-icon><x-ui::icon name="alert" /></x-ui::trace-icon>
      <x-ui::trace-title>Request timed out</x-ui::trace-title>
      <x-ui::trace-description>30s</x-ui::trace-description>
    </x-ui::trace-line>

    <x-ui::trace-collapsible>
      <x-ui::trace-collapsible-trigger>
        <x-ui::trace-line>
          <x-ui::trace-icon><x-ui::icon name="box" /></x-ui::trace-icon>
          <x-ui::trace-title>Read 3 files</x-ui::trace-title>
          <x-ui::trace-description>0.8s</x-ui::trace-description>
        </x-ui::trace-line>
      </x-ui::trace-collapsible-trigger>
      <x-ui::trace-collapsible-content>
        <div class="grid gap-1.5 text-sm">
          <div class="font-mono text-xs">resources/views/components/trace.blade.php</div>
          <div class="font-mono text-xs">resources/views/components/trace-line.blade.php</div>
          <div class="font-mono text-xs">resources/js/components/questionnaire.js</div>
        </div>
      </x-ui::trace-collapsible-content>
    </x-ui::trace-collapsible>
  </x-ui::trace>

  <x-ui::trace>
    <x-ui::trace-collapsible :open="true">
      <x-ui::trace-collapsible-trigger>
        <x-ui::trace-line>
          <x-ui::trace-icon><x-ui::icon name="box" /></x-ui::trace-icon>
          <x-ui::trace-title>Terminal output</x-ui::trace-title>
        </x-ui::trace-line>
      </x-ui::trace-collapsible-trigger>
      <x-ui::trace-collapsible-content>
        <x-ui::code-block size="sm">
          <x-ui::code-block-content code="$ composer install
Done in 2.8s" wrap />
        </x-ui::code-block>
      </x-ui::trace-collapsible-content>
    </x-ui::trace-collapsible>
  </x-ui::trace>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Compact variant"
    description="A smaller subset of the same component for dense layouts."
    note="Props and slots are identical to the full showcase.">
    <x-slot:preview>
<div class="grid max-w-xl gap-4">
  <x-ui::trace>
    <x-ui::trace-line status="running">
      <x-ui::trace-icon><x-ui::icon name="loader" /></x-ui::trace-icon>
      <x-ui::trace-title>Searching documentation</x-ui::trace-title>
      <x-ui::trace-description>1.2s</x-ui::trace-description>
    </x-ui::trace-line>
  </x-ui::trace>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-xl gap-4">
  <x-ui::trace>
    <x-ui::trace-line status="running">
      <x-ui::trace-icon><x-ui::icon name="loader" /></x-ui::trace-icon>
      <x-ui::trace-title>Searching documentation</x-ui::trace-title>
      <x-ui::trace-description>1.2s</x-ui::trace-description>
    </x-ui::trace-line>
  </x-ui::trace>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::trace',
    'description' => 'trace of agent/tool steps with statuses and collapsible details.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Trace Line and Trace Collapsible.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::trace-line</code> — prop <code>status</code>: running, pending, error or null. Contains Trace Icon, Trace Title and Trace Description.</li>
        <li><code>x-ui::trace-icon</code>, <code>x-ui::trace-title</code>, <code>x-ui::trace-description</code> — layout wrappers.</li>
        <li><code>x-ui::trace-collapsible</code> — prop <code>open</code> (bool). Contains Trigger and Content.</li>
        <li><code>x-ui::trace-collapsible-trigger</code> and <code>x-ui::trace-collapsible-content</code> — wrappers for collapsible details.</li>
      </ul>
      <p class="mt-2">A11y: Trace Collapsible trigger is a real button with aria-expanded and focus ring; content is toggled with x-show. Status colours should be accompanied by text or icons. The component has no keyboard behavior beyond native elements.</p>
      <p class="mt-2">Limitations: no automatic status transitions or timing; the application updates status and description. Trace is inline layout and is not portaled.</p>',
  ])
</div>
