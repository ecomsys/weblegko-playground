@php
$c = app(\App\Content\ContentRepository::class)->demo('drawer')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="basic-drawer"
  :title="$c['examples']['basic-drawer']['title']"
  :description="$c['examples']['basic-drawer']['description'] ?? null"
  :note="$c['examples']['basic-drawer']['note'] ?? null"
>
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
  id="all-four-directions"
  :title="$c['examples']['all-four-directions']['title']"
  :description="$c['examples']['all-four-directions']['description'] ?? null"
  :note="$c['examples']['all-four-directions']['note'] ?? null"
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
  id="drawer-without-handle"
  :title="$c['examples']['drawer-without-handle']['title']"
  :description="$c['examples']['drawer-without-handle']['description'] ?? null"
  :note="$c['examples']['drawer-without-handle']['note'] ?? null"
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
  'demo' => 'drawer',
  'title' => 'x-ui::drawer',
  'props' => [
    ['class', 'string', '—'],
    ['open', 'bool', 'false'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
