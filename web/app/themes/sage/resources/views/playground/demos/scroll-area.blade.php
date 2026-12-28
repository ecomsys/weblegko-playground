@php
$c = app(\App\Content\ContentRepository::class)->demo('scroll-area')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <section class="space-y-4">
    <h2 class="text-base font-semibold tracking-tight text-foreground">{!! $c['prose']['h21'] !!}</h2>
    <p class="max-w-3xl text-sm text-muted-foreground">{!! $c['prose']['p2'] !!}</p>

    <div class="grid gap-4 md:grid-cols-3">
      <x-playground.example
  id="a-default-scrollbar"
  :title="$c['examples']['a-default-scrollbar']['title']"
  :description="$c['examples']['a-default-scrollbar']['description'] ?? null"
  :note="$c['examples']['a-default-scrollbar']['note'] ?? null"
>
        <x-slot:preview>
          <x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border">
            <div class="space-y-2 p-3 text-sm">
              @foreach (range(1, 16) as $item)
                <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
              @endforeach
            </div>
          </x-ui::scroll-area>
        </x-slot:preview>
        <x-slot:code>
@verbatim
<x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border">
  <div class="space-y-2 p-3 text-sm">
    @foreach (range(1, 16) as $item)
      <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
    @endforeach
  </div>
</x-ui::scroll-area>
@endverbatim
        </x-slot:code>
      </x-playground.example>

      <x-playground.example
  id="b-thin-scrollbar"
  :title="$c['examples']['b-thin-scrollbar']['title']"
  :description="$c['examples']['b-thin-scrollbar']['description'] ?? null"
  :note="$c['examples']['b-thin-scrollbar']['note'] ?? null"
>
        <x-slot:preview>
          <x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" style="--scrollbar-size: 0.2rem; --scrollbar-hit-area: 0.75rem;">
            <div class="space-y-2 p-3 text-sm">
              @foreach (range(1, 16) as $item)
                <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
              @endforeach
            </div>
          </x-ui::scroll-area>
        </x-slot:preview>
        <x-slot:code>
@verbatim
<x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" style="--scrollbar-size: 0.2rem; --scrollbar-hit-area: 0.75rem;">
  <div class="space-y-2 p-3 text-sm">
    @foreach (range(1, 16) as $item)
      <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
    @endforeach
  </div>
</x-ui::scroll-area>
@endverbatim
        </x-slot:code>
      </x-playground.example>

      <x-playground.example
  id="c-thick-scrollbar"
  :title="$c['examples']['c-thick-scrollbar']['title']"
  :description="$c['examples']['c-thick-scrollbar']['description'] ?? null"
  :note="$c['examples']['c-thick-scrollbar']['note'] ?? null"
>
        <x-slot:preview>
          <x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" style="--scrollbar-size: 0.75rem; --scrollbar-hit-area: 1.25rem;">
            <div class="space-y-2 p-3 text-sm">
              @foreach (range(1, 16) as $item)
                <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
              @endforeach
            </div>
          </x-ui::scroll-area>
        </x-slot:preview>
        <x-slot:code>
@verbatim
<x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" style="--scrollbar-size: 0.75rem; --scrollbar-hit-area: 1.25rem;">
  <div class="space-y-2 p-3 text-sm">
    @foreach (range(1, 16) as $item)
      <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
    @endforeach
  </div>
</x-ui::scroll-area>
@endverbatim
        </x-slot:code>
      </x-playground.example>
    </div>
  </section>

  <x-playground.example
  id="d-custom-size"
  :title="$c['examples']['d-custom-size']['title']"
  :description="$c['examples']['d-custom-size']['description'] ?? null"
  :note="$c['examples']['d-custom-size']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" style="--scrollbar-size: 0.5rem; --scrollbar-hit-area: 1.5rem;">
        <div class="space-y-2 p-3 text-sm">
          @foreach (range(1, 16) as $item)
            <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
          @endforeach
        </div>
      </x-ui::scroll-area>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" style="--scrollbar-size: 0.5rem; --scrollbar-hit-area: 1.5rem;">
  <div class="space-y-2 p-3 text-sm">
    @foreach (range(1, 16) as $item)
      <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
    @endforeach
  </div>
</x-ui::scroll-area>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="e-horizontal-scrollbar"
  :title="$c['examples']['e-horizontal-scrollbar']['title']"
  :description="$c['examples']['e-horizontal-scrollbar']['description'] ?? null"
  :note="$c['examples']['e-horizontal-scrollbar']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::scroll-area class="h-20 w-full max-w-md rounded-lg border border-border" style="--scrollbar-size: 0.5rem; --scrollbar-hit-area: 1.25rem;">
        <div class="flex w-max gap-2 p-3">
          @foreach (range(1, 14) as $item)
            <div class="shrink-0 rounded-full border border-border px-3 py-1.5 text-xs">Filter {{ $item }}</div>
          @endforeach
        </div>
      </x-ui::scroll-area>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::scroll-area class="h-20 w-full max-w-md rounded-lg border border-border" style="--scrollbar-size: 0.5rem; --scrollbar-hit-area: 1.25rem;">
  <div class="flex w-max gap-2 p-3">
    @foreach (range(1, 14) as $item)
      <div class="shrink-0 rounded-full border border-border px-3 py-1.5 text-xs">Filter {{ $item }}</div>
    @endforeach
  </div>
</x-ui::scroll-area>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="f-hit-area"
  :title="$c['examples']['f-hit-area']['title']"
  :description="$c['examples']['f-hit-area']['description'] ?? null"
  :note="$c['examples']['f-hit-area']['note'] ?? null"
>
    <x-slot:preview>
      <x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" style="--scrollbar-size: 0.375rem; --scrollbar-hit-area: 1.75rem;">
        <div class="space-y-2 p-3 text-sm">
          @foreach (range(1, 16) as $item)
            <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
          @endforeach
        </div>
      </x-ui::scroll-area>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" style="--scrollbar-size: 0.375rem; --scrollbar-hit-area: 1.75rem;">
  <div class="space-y-2 p-3 text-sm">
    @foreach (range(1, 16) as $item)
      <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
    @endforeach
  </div>
</x-ui::scroll-area>
@endverbatim
    </x-slot:code>
  </x-playground.example>
  </section>

  <section class="space-y-4">
    <h2 class="text-base font-semibold tracking-tight text-foreground">{!! $c['prose']['h22'] !!}</h2>
    <p class="max-w-3xl text-sm text-muted-foreground">{!! $c['prose']['p3'] !!}</p>

    <div class="grid gap-4 md:grid-cols-3">
      <x-playground.example
  id="always-visible"
  :title="$c['examples']['always-visible']['title']"
  :description="$c['examples']['always-visible']['description'] ?? null"
  :note="$c['examples']['always-visible']['note'] ?? null"
>
        <x-slot:preview>
          <x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" scrollbar-visibility="always" scrollbar-size="0.5rem">
            <div class="space-y-2 p-3 text-sm">
              @foreach (range(1, 16) as $item)
                <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
              @endforeach
            </div>
          </x-ui::scroll-area>
        </x-slot:preview>
        <x-slot:code>
@verbatim
<x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" scrollbar-visibility="always" scrollbar-size="0.5rem">
  <div class="space-y-2 p-3 text-sm">
    @foreach (range(1, 16) as $item)
      <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
    @endforeach
  </div>
</x-ui::scroll-area>
@endverbatim
        </x-slot:code>
      </x-playground.example>

      <x-playground.example
  id="reveal-on-hover-thin-idle"
  :title="$c['examples']['reveal-on-hover-thin-idle']['title']"
  :description="$c['examples']['reveal-on-hover-thin-idle']['description'] ?? null"
  :note="$c['examples']['reveal-on-hover-thin-idle']['note'] ?? null"
>
        <x-slot:preview>
          <x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" scrollbar-visibility="hover" scrollbar-size="0.75rem" scrollbar-idle-size="0.2rem">
            <div class="space-y-2 p-3 text-sm">
              @foreach (range(1, 16) as $item)
                <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
              @endforeach
            </div>
          </x-ui::scroll-area>
        </x-slot:preview>
        <x-slot:code>
@verbatim
<x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" scrollbar-visibility="hover" scrollbar-size="0.75rem" scrollbar-idle-size="0.2rem">
  <div class="space-y-2 p-3 text-sm">
    @foreach (range(1, 16) as $item)
      <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
    @endforeach
  </div>
</x-ui::scroll-area>
@endverbatim
        </x-slot:code>
      </x-playground.example>

      <x-playground.example
  id="reveal-on-hover-hidden-idle"
  :title="$c['examples']['reveal-on-hover-hidden-idle']['title']"
  :description="$c['examples']['reveal-on-hover-hidden-idle']['description'] ?? null"
  :note="$c['examples']['reveal-on-hover-hidden-idle']['note'] ?? null"
>
        <x-slot:preview>
          <x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" scrollbar-visibility="hover" scrollbar-size="0.75rem" scrollbar-idle-size="0">
            <div class="space-y-2 p-3 text-sm">
              @foreach (range(1, 16) as $item)
                <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
              @endforeach
            </div>
          </x-ui::scroll-area>
        </x-slot:preview>
        <x-slot:code>
@verbatim
<x-ui::scroll-area class="h-40 w-64 rounded-lg border border-border" scrollbar-visibility="hover" scrollbar-size="0.75rem" scrollbar-idle-size="0">
  <div class="space-y-2 p-3 text-sm">
    @foreach (range(1, 16) as $item)
      <div class="rounded-md bg-muted/50 px-2 py-1.5">Scrollable item {{ $item }}</div>
    @endforeach
  </div>
</x-ui::scroll-area>
@endverbatim
        </x-slot:code>
      </x-playground.example>
    </div>
  </section>

  <section class="space-y-4">
    <h2 class="text-base font-semibold tracking-tight text-foreground">{!! $c['prose']['h23'] !!}</h2>
    <p class="max-w-3xl text-sm text-muted-foreground">{!! $c['prose']['p4'] !!}</p>

    <x-playground.example
  id="chat-thin-idle-scrollbar"
  :title="$c['examples']['chat-thin-idle-scrollbar']['title']"
  :description="$c['examples']['chat-thin-idle-scrollbar']['description'] ?? null"
  :note="$c['examples']['chat-thin-idle-scrollbar']['note'] ?? null"
>
      <x-slot:preview>
<div x-data="Object.assign(uiMessageScroller({ autoScroll: true, defaultScrollPosition: 'end' }), { input: '', send() { const text = this.input.trim(); if (!text) return; const node = document.createElement('div'); node.className = 'flex w-full min-w-0 gap-2 text-sm group/message justify-end'; const bubble = document.createElement('div'); bubble.className = 'w-fit max-w-[80%] rounded-xl bg-secondary px-3 py-2 text-sm text-secondary-foreground'; bubble.textContent = text; node.appendChild(bubble); this.$refs.viewport.appendChild(node); this.input = ''; } })" class="mx-auto w-full max-w-2xl">
  <div class="flex h-96 flex-col overflow-hidden rounded-xl border border-border bg-background">
    <div class="flex items-center gap-3 border-b border-border px-4 py-3">
      <span data-slot="avatar" data-size="sm" class="group/avatar relative flex size-8 shrink-0 overflow-hidden rounded-full select-none after:absolute after:inset-0 after:rounded-full after:border after:border-border after:mix-blend-darken dark:after:mix-blend-lighten bg-muted">
        <x-ui::icon name="bot" class="size-4 m-auto" />
      </span>
      <div class="min-w-0">
        <div class="text-sm font-medium text-foreground">Weblegko Assistant</div>
        <div class="text-xs text-muted-foreground">Online · thin idle scrollbar</div>
      </div>
      <div class="ml-auto flex gap-2">
        <x-ui::button variant="outline" size="sm" x-on:click="scrollToStart()">Start</x-ui::button>
        <x-ui::button variant="outline" size="sm" x-on:click="scrollToEnd()">End</x-ui::button>
      </div>
    </div>

    <x-ui::scroll-area
      class="min-h-0 flex-1"
      scrollbar-visibility="hover"
      scrollbar-size="0.75rem"
      scrollbar-idle-size="0.2rem"
      x-data=""
    >
      <x-ui::message-scroller-content class="gap-4 p-4">
        <div class="flex justify-center">
          <span class="rounded-full border border-border bg-muted/50 px-2.5 py-1 text-xs text-muted-foreground">Today</span>
        </div>

        <x-ui::message align="start">
          <x-ui::message-content>
            <x-ui::message-header>Weblegko</x-ui::message-header>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>Hello! I am Weblegko Assistant. Ask me anything about the UI library.</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="end">
          <x-ui::message-content>
            <x-ui::message-header class="justify-end">You</x-ui::message-header>
            <x-ui::bubble variant="secondary" align="end">
              <x-ui::bubble-content>Can you show a long chat with a subtle scrollbar?</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="start">
          <x-ui::message-content>
            <x-ui::message-header>Weblegko</x-ui::message-header>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>Yes. This transcript uses MessageScroller for auto-follow and jump controls, while ScrollArea provides a thin idle scrollbar that expands on hover, wheel or drag.</x-ui::bubble-content>
            </x-ui::bubble>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>The scrollbar stays thin and unobtrusive while you read. When you interact, it becomes thicker and easier to grab. The invisible hit area remains usable even in the thin state.</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="end">
          <x-ui::message-content>
            <x-ui::message-header class="justify-end">You</x-ui::message-header>
            <x-ui::bubble variant="secondary" align="end">
              <x-ui::bubble-content>What happens on touch devices?</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="start">
          <x-ui::message-content>
            <x-ui::message-header>Weblegko</x-ui::message-header>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>On devices without hover the scrollbar stays visible, so touch scrolling works natively without depending on hover.</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="end">
          <x-ui::message-content>
            <x-ui::message-header class="justify-end">You</x-ui::message-header>
            <x-ui::bubble variant="secondary" align="end">
              <x-ui::bubble-content>Can I jump to the start or end?</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="start">
          <x-ui::message-content>
            <x-ui::message-header>Weblegko</x-ui::message-header>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>Use the Start and End buttons in the header. They call scrollToStart and scrollToEnd from MessageScroller.</x-ui::bubble-content>
            </x-ui::bubble>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>When new messages are appended to the viewport, auto-follow keeps you at the latest message while you are at the live edge.</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="end">
          <x-ui::message-content>
            <x-ui::message-header class="justify-end">You</x-ui::message-header>
            <x-ui::bubble variant="secondary" align="end">
              <x-ui::bubble-content>Looks good. Thanks!</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="start">
          <x-ui::message-content>
            <x-ui::message-header>Weblegko</x-ui::message-header>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>You are welcome. Type a message below and press Send to append it. The scrollbar will briefly expand and then return to the thin idle state.</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>
      </x-ui::message-scroller-content>
    </x-ui::scroll-area>

    <div class="flex items-center gap-2 border-t border-border p-3">
      <x-ui::input x-model="input" placeholder="Type a message..." class="flex-1" />
      <x-ui::button x-on:click="send()" variant="default" size="sm">Send</x-ui::button>
    </div>
  </div>
</div>
      </x-slot:preview>
      <x-slot:code>
@verbatim
<div x-data="Object.assign(uiMessageScroller({ autoScroll: true, defaultScrollPosition: 'end' }), { input: '', send() { const text = this.input.trim(); if (!text) return; const node = document.createElement('div'); node.className = 'flex w-full min-w-0 gap-2 text-sm group/message justify-end'; const bubble = document.createElement('div'); bubble.className = 'w-fit max-w-[80%] rounded-xl bg-secondary px-3 py-2 text-sm text-secondary-foreground'; bubble.textContent = text; node.appendChild(bubble); this.$refs.viewport.appendChild(node); this.input = ''; } })" class="mx-auto w-full max-w-2xl">
  <div class="flex h-96 flex-col overflow-hidden rounded-xl border border-border bg-background">
    <div class="flex items-center gap-3 border-b border-border px-4 py-3">
      <span data-slot="avatar" data-size="sm" class="group/avatar relative flex size-8 shrink-0 overflow-hidden rounded-full select-none after:absolute after:inset-0 after:rounded-full after:border after:border-border after:mix-blend-darken dark:after:mix-blend-lighten bg-muted">
        <x-ui::icon name="bot" class="size-4 m-auto" />
      </span>
      <div class="min-w-0">
        <div class="text-sm font-medium text-foreground">Weblegko Assistant</div>
        <div class="text-xs text-muted-foreground">Online · thin idle scrollbar</div>
      </div>
      <div class="ml-auto flex gap-2">
        <x-ui::button variant="outline" size="sm" x-on:click="scrollToStart()">Start</x-ui::button>
        <x-ui::button variant="outline" size="sm" x-on:click="scrollToEnd()">End</x-ui::button>
      </div>
    </div>

    <x-ui::scroll-area
      class="min-h-0 flex-1"
      scrollbar-visibility="hover"
      scrollbar-size="0.75rem"
      scrollbar-idle-size="0.2rem"
      x-data=""
    >
      <x-ui::message-scroller-content class="gap-4 p-4">
        <div class="flex justify-center">
          <span class="rounded-full border border-border bg-muted/50 px-2.5 py-1 text-xs text-muted-foreground">Today</span>
        </div>

        <x-ui::message align="start">
          <x-ui::message-content>
            <x-ui::message-header>Weblegko</x-ui::message-header>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>Hello! I am Weblegko Assistant. Ask me anything about the UI library.</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="end">
          <x-ui::message-content>
            <x-ui::message-header class="justify-end">You</x-ui::message-header>
            <x-ui::bubble variant="secondary" align="end">
              <x-ui::bubble-content>Can you show a long chat with a subtle scrollbar?</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="start">
          <x-ui::message-content>
            <x-ui::message-header>Weblegko</x-ui::message-header>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>Yes. This transcript uses MessageScroller for auto-follow and jump controls, while ScrollArea provides a thin idle scrollbar that expands on hover, wheel or drag.</x-ui::bubble-content>
            </x-ui::bubble>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>The scrollbar stays thin and unobtrusive while you read. When you interact, it becomes thicker and easier to grab. The invisible hit area remains usable even in the thin state.</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="end">
          <x-ui::message-content>
            <x-ui::message-header class="justify-end">You</x-ui::message-header>
            <x-ui::bubble variant="secondary" align="end">
              <x-ui::bubble-content>What happens on touch devices?</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="start">
          <x-ui::message-content>
            <x-ui::message-header>Weblegko</x-ui::message-header>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>On devices without hover the scrollbar stays visible, so touch scrolling works natively without depending on hover.</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="end">
          <x-ui::message-content>
            <x-ui::message-header class="justify-end">You</x-ui::message-header>
            <x-ui::bubble variant="secondary" align="end">
              <x-ui::bubble-content>Can I jump to the start or end?</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="start">
          <x-ui::message-content>
            <x-ui::message-header>Weblegko</x-ui::message-header>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>Use the Start and End buttons in the header. They call scrollToStart and scrollToEnd from MessageScroller.</x-ui::bubble-content>
            </x-ui::bubble>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>When new messages are appended to the viewport, auto-follow keeps you at the latest message while you are at the live edge.</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="end">
          <x-ui::message-content>
            <x-ui::message-header class="justify-end">You</x-ui::message-header>
            <x-ui::bubble variant="secondary" align="end">
              <x-ui::bubble-content>Looks good. Thanks!</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>

        <x-ui::message align="start">
          <x-ui::message-content>
            <x-ui::message-header>Weblegko</x-ui::message-header>
            <x-ui::bubble variant="default" align="start">
              <x-ui::bubble-content>You are welcome. Type a message below and press Send to append it. The scrollbar will briefly expand and then return to the thin idle state.</x-ui::bubble-content>
            </x-ui::bubble>
          </x-ui::message-content>
        </x-ui::message>
      </x-ui::message-scroller-content>
    </x-ui::scroll-area>

    <div class="flex items-center gap-2 border-t border-border p-3">
      <x-ui::input x-model="input" placeholder="Type a message..." class="flex-1" />
      <x-ui::button x-on:click="send()" variant="default" size="sm">Send</x-ui::button>
    </div>
  </div>
</div>
@endverbatim
      </x-slot:code>
    </x-playground.example>

    <div class="rounded-xl border border-border p-4 text-sm space-y-2">
      <p class="font-medium text-foreground">{!! $c['prose']['p5'] !!}</p>
      <ul class="list-disc list-inside space-y-1 text-muted-foreground">
        <li>{!! $c['prose']['li1'] !!}</li>
        <li>{!! $c['prose']['li2'] !!}</li>
        <li>{!! $c['prose']['li3'] !!}</li>
        <li>{!! $c['prose']['li4'] !!}</li>
      </ul>
    </div>
  </section>

  <section id="comparison" class="scroll-mt-24 space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">{!! $c['prose']['h24'] !!}</h2>
    <div class="grid gap-4 md:grid-cols-3">
      <div class="rounded-xl border border-border p-4 text-sm">
        <h3 class="font-medium text-foreground">{!! $c['prose']['h31'] !!}</h3>
        <p class="mt-1 text-muted-foreground">{!! $c['prose']['p6'] !!}</p>
      </div>
      <div class="rounded-xl border border-border p-4 text-sm">
        <h3 class="font-medium text-foreground">{!! $c['prose']['h32'] !!}</h3>
        <p class="mt-1 text-muted-foreground">{!! $c['prose']['p7'] !!}</p>
      </div>
      <div class="rounded-xl border border-border p-4 text-sm">
        <h3 class="font-medium text-foreground">{!! $c['prose']['h33'] !!}</h3>
        <p class="mt-1 text-muted-foreground">{!! $c['prose']['p8'] !!}</p>
      </div>
    </div>
  </section>

  @include('playground.partials.api', [
  'demo' => 'scroll-area',
  'title' => 'x-ui::scroll-area',
  'props' => [
    ['class', 'string', '—'],
    ['style', 'string', '—'],
    ['scrollbar-visibility', 'string', 'always'],
    ['scrollbar-size', 'string', '0.375rem'],
    ['scrollbar-idle-size', 'string', '0.2rem'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
