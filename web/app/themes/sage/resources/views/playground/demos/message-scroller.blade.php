<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Message Scroller manages a scrollable chat viewport with jump buttons, auto-follow and programmatic scrolling. Use it for transcripts and live streams. It is a set of components driven by Alpine uiMessageScroller state.
  </p>

  <x-playground.example
    title="Full showcase"
    description="The original demonstration with a long conversation, start/end buttons and programmatic jumps."
    note="Preserved without changes.">
    <x-slot:preview>
@php
  $conversation = [
      ['id' => 'm1', 'from' => 'assistant', 'text' => 'Hello! I am Weblegko, your UI assistant.'],
      ['id' => 'm2', 'from' => 'user', 'text' => 'Can you scroll a long chat transcript?'],
      ['id' => 'm3', 'from' => 'assistant', 'text' => 'Yes. MessageScroller anchors turns and follows the live edge.'],
      ['id' => 'm4', 'from' => 'user', 'text' => 'Show me the scroll controls.'],
      ['id' => 'm5', 'from' => 'assistant', 'text' => 'Use MessageScrollerButton for jumping to the start or end.'],
      ['id' => 'm6', 'from' => 'user', 'text' => 'What about opening a saved thread?'],
      ['id' => 'm7', 'from' => 'assistant', 'text' => 'Set defaultScrollPosition to "start" or "last-anchor".'],
      ['id' => 'm8', 'from' => 'user', 'text' => 'Can I jump to a specific message?'],
      ['id' => 'm9', 'from' => 'assistant', 'text' => 'Call scrollToMessage(id) with a stable message id.'],
      ['id' => 'm10', 'from' => 'user', 'text' => 'Does it follow streamed responses?'],
      ['id' => 'm11', 'from' => 'assistant', 'text' => 'With autoScroll enabled, new content stays in view while you are at the live edge.'],
      ['id' => 'm12', 'from' => 'user', 'text' => 'Great, this is the latest message.'],
  ];
@endphp

<x-ui::message-scroller-provider class="contents">
  <div class="grid max-w-xl gap-3">
    <div class="h-80 overflow-hidden rounded-xl border border-border">
      <x-ui::message-scroller>
        <x-ui::message-scroller-viewport id="demo-messages" class="p-4">
          <x-ui::message-scroller-content>
            @foreach ($conversation as $message)
              <x-ui::message-scroller-item :message-id="$message['id']" :scroll-anchor="$message['from'] === 'user'">
                <x-ui::message :align="$message['from'] === 'user' ? 'end' : 'start'">
                  <x-ui::message-content>
                    <x-ui::message-header class="{{ $message['from'] === 'user' ? 'justify-end' : '' }}">
                      {{ $message['from'] === 'user' ? 'You' : 'Weblegko' }}
                    </x-ui::message-header>
                    <x-ui::bubble :variant="$message['from'] === 'user' ? 'secondary' : 'default'" :align="$message['from'] === 'user' ? 'end' : 'start'">
                      <x-ui::bubble-content>{{ $message['text'] }}</x-ui::bubble-content>
                    </x-ui::bubble>
                  </x-ui::message-content>
                </x-ui::message>
              </x-ui::message-scroller-item>
            @endforeach
          </x-ui::message-scroller-content>
        </x-ui::message-scroller-viewport>
        <x-ui::message-scroller-button direction="start" />
        <x-ui::message-scroller-button direction="end" />
      </x-ui::message-scroller>
    </div>

    <div class="flex flex-wrap gap-2">
      <x-ui::button variant="outline" size="sm" x-on:click="scrollToStart()">Scroll to start</x-ui::button>
      <x-ui::button variant="outline" size="sm" x-on:click="scrollToMessage('m8')">Jump to message 8</x-ui::button>
      <x-ui::button variant="outline" size="sm" x-on:click="scrollToEnd()">Scroll to end</x-ui::button>
    </div>
  </div>
</x-ui::message-scroller-provider>
    </x-slot:preview>
    <x-slot:code>
@verbatim
@php
  $conversation = [
      ['id' => 'm1', 'from' => 'assistant', 'text' => 'Hello! I am Weblegko, your UI assistant.'],
      ['id' => 'm2', 'from' => 'user', 'text' => 'Can you scroll a long chat transcript?'],
      ['id' => 'm3', 'from' => 'assistant', 'text' => 'Yes. MessageScroller anchors turns and follows the live edge.'],
      ['id' => 'm4', 'from' => 'user', 'text' => 'Show me the scroll controls.'],
      ['id' => 'm5', 'from' => 'assistant', 'text' => 'Use MessageScrollerButton for jumping to the start or end.'],
      ['id' => 'm6', 'from' => 'user', 'text' => 'What about opening a saved thread?'],
      ['id' => 'm7', 'from' => 'assistant', 'text' => 'Set defaultScrollPosition to "start" or "last-anchor".'],
      ['id' => 'm8', 'from' => 'user', 'text' => 'Can I jump to a specific message?'],
      ['id' => 'm9', 'from' => 'assistant', 'text' => 'Call scrollToMessage(id) with a stable message id.'],
      ['id' => 'm10', 'from' => 'user', 'text' => 'Does it follow streamed responses?'],
      ['id' => 'm11', 'from' => 'assistant', 'text' => 'With autoScroll enabled, new content stays in view while you are at the live edge.'],
      ['id' => 'm12', 'from' => 'user', 'text' => 'Great, this is the latest message.'],
  ];
@endphp

<x-ui::message-scroller-provider class="contents">
  <div class="grid max-w-xl gap-3">
    <div class="h-80 overflow-hidden rounded-xl border border-border">
      <x-ui::message-scroller>
        <x-ui::message-scroller-viewport id="demo-messages" class="p-4">
          <x-ui::message-scroller-content>
            @foreach ($conversation as $message)
              <x-ui::message-scroller-item :message-id="$message['id']" :scroll-anchor="$message['from'] === 'user'">
                <x-ui::message :align="$message['from'] === 'user' ? 'end' : 'start'">
                  <x-ui::message-content>
                    <x-ui::message-header class="{{ $message['from'] === 'user' ? 'justify-end' : '' }}">
                      {{ $message['from'] === 'user' ? 'You' : 'Weblegko' }}
                    </x-ui::message-header>
                    <x-ui::bubble :variant="$message['from'] === 'user' ? 'secondary' : 'default'" :align="$message['from'] === 'user' ? 'end' : 'start'">
                      <x-ui::bubble-content>{{ $message['text'] }}</x-ui::bubble-content>
                    </x-ui::bubble>
                  </x-ui::message-content>
                </x-ui::message>
              </x-ui::message-scroller-item>
            @endforeach
          </x-ui::message-scroller-content>
        </x-ui::message-scroller-viewport>
        <x-ui::message-scroller-button direction="start" />
        <x-ui::message-scroller-button direction="end" />
      </x-ui::message-scroller>
    </div>

    <div class="flex flex-wrap gap-2">
      <x-ui::button variant="outline" size="sm" x-on:click="scrollToStart()">Scroll to start</x-ui::button>
      <x-ui::button variant="outline" size="sm" x-on:click="scrollToMessage('m8')">Jump to message 8</x-ui::button>
      <x-ui::button variant="outline" size="sm" x-on:click="scrollToEnd()">Scroll to end</x-ui::button>
    </div>
  </div>
</x-ui::message-scroller-provider>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Compact variant"
    description="A short transcript with a single jump button."
    note="Props and slots are identical.">
    <x-slot:preview>
<div class="grid max-w-xl gap-4">
  <x-ui::message-scroller-provider class="contents">
    <div class="h-64 overflow-hidden rounded-xl border border-border">
      <x-ui::message-scroller>
        <x-ui::message-scroller-viewport class="p-4">
          <x-ui::message-scroller-content>
            <x-ui::message-scroller-item message-id="a"><x-ui::bubble><x-ui::bubble-content>Hello</x-ui::bubble-content></x-ui::bubble></x-ui::message-scroller-item>
            <x-ui::message-scroller-item message-id="b"><x-ui::bubble align="end"><x-ui::bubble-content>Hi</x-ui::bubble-content></x-ui::bubble></x-ui::message-scroller-item>
          </x-ui::message-scroller-content>
        </x-ui::message-scroller-viewport>
        <x-ui::message-scroller-button direction="end" />
      </x-ui::message-scroller>
    </div>
  </x-ui::message-scroller-provider>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid max-w-xl gap-4">
  <x-ui::message-scroller-provider class="contents">
    <div class="h-64 overflow-hidden rounded-xl border border-border">
      <x-ui::message-scroller>
        <x-ui::message-scroller-viewport class="p-4">
          <x-ui::message-scroller-content>
            <x-ui::message-scroller-item message-id="a"><x-ui::bubble><x-ui::bubble-content>Hello</x-ui::bubble-content></x-ui::bubble></x-ui::message-scroller-item>
            <x-ui::message-scroller-item message-id="b"><x-ui::bubble align="end"><x-ui::bubble-content>Hi</x-ui::bubble-content></x-ui::bubble></x-ui::message-scroller-item>
          </x-ui::message-scroller-content>
        </x-ui::message-scroller-viewport>
        <x-ui::message-scroller-button direction="end" />
      </x-ui::message-scroller>
    </div>
  </x-ui::message-scroller-provider>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::message-scroller',
    'description' => 'scrollable transcript viewport with jump controls and auto-follow.',
    'props' => [
      ['autoScroll', 'bool', "true", 'Passed to Message Scroller Provider options; follows new content while at the live edge.'],
      ['defaultScrollPosition', 'string', "end", 'start, end or last-anchor.'],
      ['class', 'string', '—', 'Merged with the root classes.'],
    ],
    'events' => [
      ['ui-message-scroller-scroll', 'Message Scroller', 'Fired on scroll with start and end booleans.'],
      ['ui-message-scroller-jump', 'Message Scroller', 'Fired by scrollToMessage with messageId.'],
    ],
    'slots' => [
      ['default', 'Viewport, content, items and buttons.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::message-scroller-provider</code> — wrapper that provides Alpine <code>uiMessageScroller</code> state; accepts <code>class</code>.</li>
        <li><code>x-ui::message-scroller</code> — root with <code>data-slot="message-scroller"</code> and overflow hidden.</li>
        <li><code>x-ui::message-scroller-viewport</code> — scroll container; <code>x-ref="viewport"</code> and <code>x-on:scroll</code>.</li>
        <li><code>x-ui::message-scroller-content</code> and <code>x-ui::message-scroller-item</code> — props <code>message-id</code> and <code>scroll-anchor</code>.</li>
        <li><code>x-ui::message-scroller-button</code> — prop <code>direction</code> start or end; calls scrollToStart/scrollToEnd.</li>
      </ul>
      <p class="mt-2">Methods: scrollToStart, scrollToEnd, scrollToMessage(id). State: canScrollStart, canScrollEnd, following.</p>
      <p class="mt-2">A11y: the viewport is a scroll container; jump buttons are real buttons. Auto-follow only scrolls when the user is at the live edge, so manual reading is not interrupted. There is no live region for new messages; add one if needed.</p>
      <p class="mt-2">Limitations: client-side only; MutationObserver follows DOM changes. Scroll positions are not persisted. Very large transcripts can make MutationObserver expensive. The component is inline, not portaled.</p>',
  ])
</div>
