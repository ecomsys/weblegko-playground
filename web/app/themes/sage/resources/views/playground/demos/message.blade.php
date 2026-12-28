@php
$c = app(\App\Content\ContentRepository::class)->demo('message')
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
  id="compact-variant"
  :title="$c['examples']['compact-variant']['title']"
  :description="$c['examples']['compact-variant']['description'] ?? null"
  :note="$c['examples']['compact-variant']['note'] ?? null"
>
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
  'demo' => 'message',
  'title' => 'x-ui::message',
  'props' => [
    ['align', 'string', 'start'],
    ['variant', 'string', 'default'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
    ['default'],
  ],
])
</div>
