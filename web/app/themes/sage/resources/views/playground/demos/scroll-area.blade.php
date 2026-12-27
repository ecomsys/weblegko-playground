<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Scroll Area is a styled scroll container. It keeps native scrolling and adds a custom scrollbar whose visible thickness and invisible hit area can be tuned with CSS variables. Use it for long lists, side panels, code viewers and horizontal chip rows.
  </p>

  <section class="space-y-4">
    <h2 class="text-base font-semibold tracking-tight text-foreground">Scrollbar comparison</h2>
    <p class="max-w-3xl text-sm text-muted-foreground">
      All examples below use the same container size and comparable content. The only intentional difference is the scrollbar configuration.
    </p>

    <div class="grid gap-4 md:grid-cols-3">
      <x-playground.example
        title="A. Default scrollbar"
        description="Library defaults: --scrollbar-size 0.375rem and --scrollbar-hit-area 1rem."
        note="Use this as the baseline for comparison.">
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
        title="B. Thin scrollbar"
        description="A thinner visible thumb while keeping a usable hit area."
        note="Visible thickness is 0.2rem.">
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
        title="C. Thick scrollbar"
        description="A thicker visible thumb for coarse pointers or touch."
        note="Visible thickness is 0.75rem.">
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
    title="D. Custom size"
    description="Set your own visible thickness and hit area with CSS variables on the root."
    note="Change --scrollbar-size for the visible thumb and --scrollbar-hit-area for the invisible grab area.">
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
    title="E. Horizontal scrollbar"
    description="The same variables control the horizontal thumb. Its height is --scrollbar-size and its track height is --scrollbar-hit-area."
    note="Scroll sideways with the mouse wheel while holding Shift, a horizontal touchpad gesture, or by dragging the thumb.">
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
    title="F. Hit area"
    description="The visible thumb stays at the default 0.375rem while the invisible grab area grows to 1.75rem."
    note="This makes the scrollbar easier to grab without changing its visual thickness.">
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
    <h2 class="text-base font-semibold tracking-tight text-foreground">Scrollbar visibility</h2>
    <p class="max-w-3xl text-sm text-muted-foreground">
      Visibility modes control whether the custom scrollbar stays visible or reveals itself on interaction. The hit area stays unchanged.
    </p>

    <div class="grid gap-4 md:grid-cols-3">
      <x-playground.example
        title="Always visible"
        description="scrollbar-visibility is always by default. The scrollbar keeps the given thickness."
        note="Visible thickness is 0.5rem."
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
        title="Reveal on hover (thin idle)"
        description="In idle state the scrollbar is thin. It expands on hover, scroll or drag."
        note="Idle thickness is 0.2rem, active thickness is 0.75rem."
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
        title="Reveal on hover (hidden idle)"
        description="In idle state the scrollbar is invisible but keeps its hit area. It appears on hover, scroll or drag."
        note="Use scrollbar-idle-size 0 for the hidden idle state."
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
    <h2 class="text-base font-semibold tracking-tight text-foreground">Chat — Thin Idle Scrollbar</h2>
    <p class="max-w-3xl text-sm text-muted-foreground">
      A chat transcript that uses MessageScroller state and ScrollArea thin idle scrollbar in a single scroll container.
    </p>

    <x-playground.example
      title="Chat — Thin Idle Scrollbar"
      description="Example of a chat interface using MessageScroller with a subtle scrollbar that expands during interaction."
      note="ScrollArea provides the scrollbar and hit area; MessageScroller provides auto-follow, jump buttons and scroll state. Both work on the same viewport.">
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
      <p class="font-medium text-foreground">How the integration works</p>
      <ul class="list-disc list-inside space-y-1 text-muted-foreground">
        <li>ScrollArea owns the single scroll viewport and the custom scrollbar with hit area.</li>
        <li>MessageScroller state is attached to a wrapper, with <code>x-data=&quot;&quot;</code> on ScrollArea so its viewport registers as <code>$refs.viewport</code>.</li>
        <li>Attributes <code>scrollbar-visibility=&quot;hover&quot;</code>, <code>scrollbar-size</code> and <code>scrollbar-idle-size</code> control visible thickness.</li>
        <li>New messages are appended to the viewport; MessageScroller auto-follow keeps the latest message in view when at the live edge.</li>
      </ul>
    </div>
  </section>

  <section id="comparison" class="scroll-mt-24 space-y-3">
    <h2 class="text-base font-semibold tracking-tight text-foreground">ScrollArea, Carousel and plain CSS overflow</h2>
    <div class="grid gap-4 md:grid-cols-3">
      <div class="rounded-xl border border-border p-4 text-sm">
        <h3 class="font-medium text-foreground">ScrollArea</h3>
        <p class="mt-1 text-muted-foreground">For large content inside a fixed area. Native scrolling in any direction. The user chooses the position.</p>
      </div>
      <div class="rounded-xl border border-border p-4 text-sm">
        <h3 class="font-medium text-foreground">Carousel</h3>
        <p class="mt-1 text-muted-foreground">For browsing a sequence of items. Adds scroll snap and optional previous/next buttons.</p>
      </div>
      <div class="rounded-xl border border-border p-4 text-sm">
        <h3 class="font-medium text-foreground">Plain CSS overflow</h3>
        <p class="mt-1 text-muted-foreground">For simple cases where the default browser scrollbar is enough and no component API is needed.</p>
      </div>
    </div>
  </section>

  @include('playground.partials.api', [
    'title' => 'x-ui::scroll-area',
    'description' => 'styled scroll container with a custom scrollbar driven by CSS variables.',
    'props' => [
      ['class', 'string', '—', 'Merged with the root classes; set height, width, border and radius here.'],
      ['style', 'string', '—', 'Use --scrollbar-size, --scrollbar-idle-size and --scrollbar-hit-area to tune the scrollbar.'],
      ['scrollbar-visibility', 'string', 'always', 'always keeps the scrollbar visible; hover reveals it on interaction.'],
      ['scrollbar-size', 'string', '0.375rem', 'Visible scrollbar thickness in the active state.'],
      ['scrollbar-idle-size', 'string', '0.2rem', 'Visible thickness in idle state for hover mode. Use 0 for a fully hidden idle scrollbar.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Scrollable content placed inside the viewport.'],
    ],
    'notes' => '<p>Markup: a root <code>div</code> with <code>data-slot=&quot;scroll-area&quot;</code>, a viewport with <code>data-slot=&quot;scroll-area-viewport&quot;</code>, and custom vertical and horizontal scrollbar tracks with thumbs. The viewport keeps <code>tabindex=&quot;0&quot;</code> and a <code>focus-visible</code> ring. Native scrollbars are hidden with the <code>no-scrollbar</code> utility, but native scrolling remains active.</p>
      <p class=\"mt-2\">Variables: <code>--scrollbar-size</code> controls the visible thumb thickness in the active state (default 0.375rem). <code>--scrollbar-idle-size</code> controls the visible thickness in idle state for hover mode (default 0.2rem; use 0 for a fully hidden idle scrollbar). <code>--scrollbar-hit-area</code> controls the invisible grab area (default 1rem). The thumb length is calculated by JavaScript from the ratio of visible size to content size. The hit area must be at least as large as the visible size.</p>
      <p class=\"mt-2\">Visibility: <code>always</code> keeps the scrollbar visible at all times. <code>hover</code> shows a thin or hidden scrollbar in idle state and expands it on hover, wheel or touchpad scroll, and during drag. The scrollbar reveals for about 1.2 seconds after scrolling. On devices without hover it stays visible. Transitions are disabled when <code>prefers-reduced-motion</code> is set.</p>
      <p class=\"mt-2\">Supported input: mouse wheel, horizontal touchpad gestures, Shift + mouse wheel, scrollbar dragging, touch swipe and keyboard. Floating components opened inside Scroll Area use the shared portal and are not clipped.</p>',
  ])
</div>
