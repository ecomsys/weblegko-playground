<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    This page demonstrates the message component family. The first example preserves the full original showcase; the second shows a compact variant. See the API Reference for props, slots and limitations.
  </p>

  <x-playground.example
    title="Full showcase"
    description="The original demonstration of all variants, sizes and states for this component."
    note="Preserved without changes. Use it as a reference for composition.">
    <x-slot:preview>
<div class="grid max-w-xl gap-8">
  <x-ui::message-group>
    <x-ui::message>
      <x-ui::message-avatar>
        <x-ui::avatar>
          <x-ui::avatar-fallback>WL</x-ui::avatar-fallback>
        </x-ui::avatar>
      </x-ui::message-avatar>
      <x-ui::message-content>
        <x-ui::message-header>
          Weblegko
          <span class="ml-auto text-xs font-normal">10:30</span>
        </x-ui::message-header>
        <x-ui::bubble>
          <x-ui::bubble-content>How can I help you today?</x-ui::bubble-content>
        </x-ui::bubble>
        <x-ui::message-footer>Assistant</x-ui::message-footer>
      </x-ui::message-content>
    </x-ui::message>

    <x-ui::message align="end">
      <x-ui::message-avatar>
        <x-ui::avatar>
          <x-ui::avatar-fallback>ME</x-ui::avatar-fallback>
        </x-ui::avatar>
      </x-ui::message-avatar>
      <x-ui::message-content>
        <x-ui::message-header class="justify-end">You</x-ui::message-header>
        <x-ui::bubble variant="secondary" align="end">
          <x-ui::bubble-content>Show me message alignment and grouping.</x-ui::bubble-content>
        </x-ui::bubble>
      </x-ui::message-content>
    </x-ui::message>
  </x-ui::message-group>

  <x-ui::message-group>
    <x-ui::message variant="ghost">
      <x-ui::message-avatar>
        <x-ui::avatar>
          <x-ui::avatar-fallback>WL</x-ui::avatar-fallback>
        </x-ui::avatar>
      </x-ui::message-avatar>
      <x-ui::message-content>
        <x-ui::message-header>Ghost variant</x-ui::message-header>
        <x-ui::bubble variant="ghost">
          <x-ui::bubble-content>Ghost messages drop the bubble surface and horizontal padding.</x-ui::bubble-content>
        </x-ui::bubble>
      </x-ui::message-content>
    </x-ui::message>
  </x-ui::message-group>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-xl gap-8">
  <x-ui::message-group>
    <x-ui::message>
      <x-ui::message-avatar>
        <x-ui::avatar>
          <x-ui::avatar-fallback>WL</x-ui::avatar-fallback>
        </x-ui::avatar>
      </x-ui::message-avatar>
      <x-ui::message-content>
        <x-ui::message-header>
          Weblegko
          <span class="ml-auto text-xs font-normal">10:30</span>
        </x-ui::message-header>
        <x-ui::bubble>
          <x-ui::bubble-content>How can I help you today?</x-ui::bubble-content>
        </x-ui::bubble>
        <x-ui::message-footer>Assistant</x-ui::message-footer>
      </x-ui::message-content>
    </x-ui::message>

    <x-ui::message align="end">
      <x-ui::message-avatar>
        <x-ui::avatar>
          <x-ui::avatar-fallback>ME</x-ui::avatar-fallback>
        </x-ui::avatar>
      </x-ui::message-avatar>
      <x-ui::message-content>
        <x-ui::message-header class="justify-end">You</x-ui::message-header>
        <x-ui::bubble variant="secondary" align="end">
          <x-ui::bubble-content>Show me message alignment and grouping.</x-ui::bubble-content>
        </x-ui::bubble>
      </x-ui::message-content>
    </x-ui::message>
  </x-ui::message-group>

  <x-ui::message-group>
    <x-ui::message variant="ghost">
      <x-ui::message-avatar>
        <x-ui::avatar>
          <x-ui::avatar-fallback>WL</x-ui::avatar-fallback>
        </x-ui::avatar>
      </x-ui::message-avatar>
      <x-ui::message-content>
        <x-ui::message-header>Ghost variant</x-ui::message-header>
        <x-ui::bubble variant="ghost">
          <x-ui::bubble-content>Ghost messages drop the bubble surface and horizontal padding.</x-ui::bubble-content>
        </x-ui::bubble>
      </x-ui::message-content>
    </x-ui::message>
  </x-ui::message-group>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Compact variant"
    description="A smaller subset of the same component for dense layouts."
    note="Props and slots are identical to the full showcase.">
    <x-slot:preview>
<div class="grid max-w-md gap-4">
  <x-ui::message>
    <x-ui::message-content>
      <x-ui::message-header>Weblegko</x-ui::message-header>
      <x-ui::bubble><x-ui::bubble-content>Short message</x-ui::bubble-content></x-ui::bubble>
    </x-ui::message-content>
  </x-ui::message>
  <x-ui::message>
    <x-ui::message-content>
      <x-ui::message-header>You</x-ui::message-header>
      <x-ui::bubble align="end" variant="secondary"><x-ui::bubble-content>Reply</x-ui::bubble-content></x-ui::bubble>
    </x-ui::message-content>
  </x-ui::message>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-md gap-4">
  <x-ui::message>
    <x-ui::message-content>
      <x-ui::message-header>Weblegko</x-ui::message-header>
      <x-ui::bubble><x-ui::bubble-content>Short message</x-ui::bubble-content></x-ui::bubble>
    </x-ui::message-content>
  </x-ui::message>
  <x-ui::message>
    <x-ui::message-content>
      <x-ui::message-header>You</x-ui::message-header>
      <x-ui::bubble align="end" variant="secondary"><x-ui::bubble-content>Reply</x-ui::bubble-content></x-ui::bubble>
    </x-ui::message-content>
  </x-ui::message>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::message',
    'description' => 'message row with alignment and variant.',
    'props' => [
      ['align', 'string', "start", "start or end."],
      ['variant', 'string', "default", "default or other variants supported by the class map."],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Message Content and Message Header.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::message-content</code> and <code>x-ui::message-header</code> — layout wrappers for content and header text.</li>
      </ul>
      <p class="mt-2">A11y: Message has no fixed role. Use list or article semantics for a transcript. Alignment is visual; do not rely on alignment alone to convey authorship. The component has no keyboard behavior.</p>
      <p class="mt-2">Limitations: Message is a layout wrapper; bubbles carry the visual surface. It is inline layout and is not portaled.</p>',
  ])
</div>
