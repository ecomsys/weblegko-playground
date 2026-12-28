@php
$c = app(\App\Content\ContentRepository::class)->demo('message-scroller')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="full-showcase"
  :title="$c['examples']['full-showcase']['title']"
  :description="$c['examples']['full-showcase']['description'] ?? null"
  :note="$c['examples']['full-showcase']['note'] ?? null"
>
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
  id="compact-variant"
  :title="$c['examples']['compact-variant']['title']"
  :description="$c['examples']['compact-variant']['description'] ?? null"
  :note="$c['examples']['compact-variant']['note'] ?? null"
>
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
  'demo' => 'message-scroller',
  'title' => 'x-ui::message-scroller',
  'props' => [
    ['autoScroll', 'bool', 'true'],
    ['defaultScrollPosition', 'string', 'end'],
    ['class', 'string', '—'],
  ],
  'events' => [
    ['ui-message-scroller-scroll', 'Message Scroller'],
    ['ui-message-scroller-jump', 'Message Scroller'],
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
