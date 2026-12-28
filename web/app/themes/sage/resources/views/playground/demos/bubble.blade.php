@php
$c = app(\App\Content\ContentRepository::class)->demo('bubble')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="conversation"
  :title="$c['examples']['conversation']['title']"
  :description="$c['examples']['conversation']['description'] ?? null"
  :note="$c['examples']['conversation']['note'] ?? null"
>
    <x-slot:preview>
<div class="mx-auto max-w-2xl rounded-2xl border border-border bg-card p-4 sm:p-6">
  <div class="flex flex-col gap-6">
    <x-ui::message>
      <x-ui::message-avatar>
        <x-ui::avatar>
          <x-ui::avatar-fallback>WL</x-ui::avatar-fallback>
        </x-ui::avatar>
      </x-ui::message-avatar>
      <x-ui::message-content>
        <x-ui::message-header>
          Weblegko
          <span class="ml-auto text-xs font-normal text-muted-foreground">10:24</span>
        </x-ui::message-header>
        <x-ui::bubble-group>
          <x-ui::bubble>
            <x-ui::bubble-content>Good morning. I reviewed the new component catalog.</x-ui::bubble-content>
          </x-ui::bubble>
          <x-ui::bubble>
            <x-ui::bubble-content>The Bubble page now uses grouped messages and clear spacing.</x-ui::bubble-content>
          </x-ui::bubble>
          <x-ui::bubble class="mb-3">
            <x-ui::bubble-content>Let me know if you want a second pass on the wording.</x-ui::bubble-content>
            <x-ui::bubble-reactions side="bottom" align="start">
              <span class="px-1.5">👍 2</span>
              <span class="px-1.5">✨ 1</span>
            </x-ui::bubble-reactions>
          </x-ui::bubble>
        </x-ui::bubble-group>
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
        <x-ui::message-header class="justify-end">
          You
          <span class="ml-2 text-xs font-normal text-muted-foreground">10:27</span>
        </x-ui::message-header>
        <x-ui::bubble-group>
          <x-ui::bubble align="end" variant="secondary">
            <x-ui::bubble-content>Looks good. Can you add a longer example too?</x-ui::bubble-content>
          </x-ui::bubble>
          <x-ui::bubble align="end" variant="secondary">
            <x-ui::bubble-content>This message contains a long unbroken value: https://weblegko-ui.example.com/components/bubble/reactions-state</x-ui::bubble-content>
          </x-ui::bubble>
        </x-ui::bubble-group>
      </x-ui::message-content>
    </x-ui::message>

    <x-ui::message>
      <x-ui::message-avatar>
        <x-ui::avatar>
          <x-ui::avatar-fallback>WL</x-ui::avatar-fallback>
        </x-ui::avatar>
      </x-ui::message-avatar>
      <x-ui::message-content>
        <x-ui::message-header>
          Weblegko
          <span class="ml-auto text-xs font-normal text-muted-foreground">10:31</span>
        </x-ui::message-header>
        <x-ui::bubble-group class="gap-4">
          <x-ui::bubble>
            <x-ui::bubble-content>Sure. I also checked the reaction cluster on a narrow screen.</x-ui::bubble-content>
          </x-ui::bubble>
          <x-ui::bubble class="mb-3">
            <x-ui::bubble-content>Reaction chips stay inside the bubble width and wrap when needed.</x-ui::bubble-content>
            <x-ui::bubble-reactions side="top" align="end">
              <span class="px-1.5">❤️ 4</span>
              <span class="px-1.5">🎉 1</span>
              <span class="px-1.5">👍 9</span>
            </x-ui::bubble-reactions>
          </x-ui::bubble>
        </x-ui::bubble-group>
        <x-ui::message-footer>Assistant</x-ui::message-footer>
      </x-ui::message-content>
    </x-ui::message>
  </div>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="mx-auto max-w-2xl rounded-2xl border border-border bg-card p-4 sm:p-6">
  <div class="flex flex-col gap-6">
    <x-ui::message>
      <x-ui::message-avatar>
        <x-ui::avatar>
          <x-ui::avatar-fallback>WL</x-ui::avatar-fallback>
        </x-ui::avatar>
      </x-ui::message-avatar>
      <x-ui::message-content>
        <x-ui::message-header>
          Weblegko
          <span class="ml-auto text-xs font-normal text-muted-foreground">10:24</span>
        </x-ui::message-header>
        <x-ui::bubble-group>
          <x-ui::bubble>
            <x-ui::bubble-content>Good morning. I reviewed the new component catalog.</x-ui::bubble-content>
          </x-ui::bubble>
          <x-ui::bubble>
            <x-ui::bubble-content>The Bubble page now uses grouped messages and clear spacing.</x-ui::bubble-content>
          </x-ui::bubble>
          <x-ui::bubble class="mb-3">
            <x-ui::bubble-content>Let me know if you want a second pass on the wording.</x-ui::bubble-content>
            <x-ui::bubble-reactions side="bottom" align="start">
              <span class="px-1.5">👍 2</span>
              <span class="px-1.5">✨ 1</span>
            </x-ui::bubble-reactions>
          </x-ui::bubble>
        </x-ui::bubble-group>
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
        <x-ui::message-header class="justify-end">
          You
          <span class="ml-2 text-xs font-normal text-muted-foreground">10:27</span>
        </x-ui::message-header>
        <x-ui::bubble-group>
          <x-ui::bubble align="end" variant="secondary">
            <x-ui::bubble-content>Looks good. Can you add a longer example too?</x-ui::bubble-content>
          </x-ui::bubble>
          <x-ui::bubble align="end" variant="secondary">
            <x-ui::bubble-content>This message contains a long unbroken value: https://weblegko-ui.example.com/components/bubble/reactions-state</x-ui::bubble-content>
          </x-ui::bubble>
        </x-ui::bubble-group>
      </x-ui::message-content>
    </x-ui::message>

    <x-ui::message>
      <x-ui::message-avatar>
        <x-ui::avatar>
          <x-ui::avatar-fallback>WL</x-ui::avatar-fallback>
        </x-ui::avatar>
      </x-ui::message-avatar>
      <x-ui::message-content>
        <x-ui::message-header>
          Weblegko
          <span class="ml-auto text-xs font-normal text-muted-foreground">10:31</span>
        </x-ui::message-header>
        <x-ui::bubble-group class="gap-4">
          <x-ui::bubble>
            <x-ui::bubble-content>Sure. I also checked the reaction cluster on a narrow screen.</x-ui::bubble-content>
          </x-ui::bubble>
          <x-ui::bubble class="mb-3">
            <x-ui::bubble-content>Reaction chips stay inside the bubble width and wrap when needed.</x-ui::bubble-content>
            <x-ui::bubble-reactions side="top" align="end">
              <span class="px-1.5">❤️ 4</span>
              <span class="px-1.5">🎉 1</span>
              <span class="px-1.5">👍 9</span>
            </x-ui::bubble-reactions>
          </x-ui::bubble>
        </x-ui::bubble-group>
        <x-ui::message-footer>Assistant</x-ui::message-footer>
      </x-ui::message-content>
    </x-ui::message>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="message-variants"
  :title="$c['examples']['message-variants']['title']"
  :description="$c['examples']['message-variants']['description'] ?? null"
  :note="$c['examples']['message-variants']['note'] ?? null"
>
    <x-slot:preview>
<div class="grid gap-4 sm:grid-cols-2">
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Default</p>
    <x-ui::bubble>
      <x-ui::bubble-content>Default bubble</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Secondary</p>
    <x-ui::bubble variant="secondary">
      <x-ui::bubble-content>Secondary bubble</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Muted</p>
    <x-ui::bubble variant="muted">
      <x-ui::bubble-content>Muted bubble</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Tinted</p>
    <x-ui::bubble variant="tinted">
      <x-ui::bubble-content>Tinted bubble</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Outline</p>
    <x-ui::bubble variant="outline">
      <x-ui::bubble-content>Outline bubble</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Ghost</p>
    <x-ui::bubble variant="ghost">
      <x-ui::bubble-content>Ghost bubble without a surface</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
  <div class="space-y-2 sm:col-span-2">
    <p class="text-xs font-medium text-muted-foreground">Destructive</p>
    <x-ui::bubble variant="destructive">
      <x-ui::bubble-content>Destructive bubble</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid gap-4 sm:grid-cols-2">
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Default</p>
    <x-ui::bubble>
      <x-ui::bubble-content>Default bubble</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Secondary</p>
    <x-ui::bubble variant="secondary">
      <x-ui::bubble-content>Secondary bubble</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Muted</p>
    <x-ui::bubble variant="muted">
      <x-ui::bubble-content>Muted bubble</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Tinted</p>
    <x-ui::bubble variant="tinted">
      <x-ui::bubble-content>Tinted bubble</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Outline</p>
    <x-ui::bubble variant="outline">
      <x-ui::bubble-content>Outline bubble</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Ghost</p>
    <x-ui::bubble variant="ghost">
      <x-ui::bubble-content>Ghost bubble without a surface</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
  <div class="space-y-2 sm:col-span-2">
    <p class="text-xs font-medium text-muted-foreground">Destructive</p>
    <x-ui::bubble variant="destructive">
      <x-ui::bubble-content>Destructive bubble</x-ui::bubble-content>
    </x-ui::bubble>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="reactions"
  :title="$c['examples']['reactions']['title']"
  :description="$c['examples']['reactions']['description'] ?? null"
  :note="$c['examples']['reactions']['note'] ?? null"
>
    <x-slot:preview>
<div class="flex flex-col gap-8">
  <x-ui::bubble class="mb-3">
    <x-ui::bubble-content>Message with several reactions.</x-ui::bubble-content>
    <x-ui::bubble-reactions side="bottom" align="start">
      <span class="px-1.5">👍 12</span>
      <span class="px-1.5">❤️ 4</span>
      <span class="px-1.5">🎉 1</span>
    </x-ui::bubble-reactions>
  </x-ui::bubble>

  <x-ui::bubble align="end" variant="secondary" class="mb-3">
    <x-ui::bubble-content>Top reactions and one active chip.</x-ui::bubble-content>
    <x-ui::bubble-reactions side="top" align="end">
      <button type="button" class="rounded-full bg-primary/10 px-1.5 text-primary">👍 8</button>
      <span class="px-1.5">🤔 2</span>
      <span class="px-1.5">✨ 3</span>
    </x-ui::bubble-reactions>
  </x-ui::bubble>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex flex-col gap-8">
  <x-ui::bubble class="mb-3">
    <x-ui::bubble-content>Message with several reactions.</x-ui::bubble-content>
    <x-ui::bubble-reactions side="bottom" align="start">
      <span class="px-1.5">👍 12</span>
      <span class="px-1.5">❤️ 4</span>
      <span class="px-1.5">🎉 1</span>
    </x-ui::bubble-reactions>
  </x-ui::bubble>

  <x-ui::bubble align="end" variant="secondary" class="mb-3">
    <x-ui::bubble-content>Top reactions and one active chip.</x-ui::bubble-content>
    <x-ui::bubble-reactions side="top" align="end">
      <button type="button" class="rounded-full bg-primary/10 px-1.5 text-primary">👍 8</button>
      <span class="px-1.5">🤔 2</span>
      <span class="px-1.5">✨ 3</span>
    </x-ui::bubble-reactions>
  </x-ui::bubble>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="bubble-groups"
  :title="$c['examples']['bubble-groups']['title']"
  :description="$c['examples']['bubble-groups']['description'] ?? null"
  :note="$c['examples']['bubble-groups']['note'] ?? null"
>
    <x-slot:preview>
<div class="flex flex-col gap-6">
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Incoming group</p>
    <x-ui::bubble-group>
      <x-ui::bubble>
        <x-ui::bubble-content>First message in the group.</x-ui::bubble-content>
      </x-ui::bubble>
      <x-ui::bubble>
        <x-ui::bubble-content>Second message, kept close to the first.</x-ui::bubble-content>
      </x-ui::bubble>
      <x-ui::bubble>
        <x-ui::bubble-content>Third message completes the turn.</x-ui::bubble-content>
      </x-ui::bubble>
    </x-ui::bubble-group>
  </div>

  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Outgoing group</p>
    <x-ui::bubble-group>
      <x-ui::bubble align="end" variant="secondary">
        <x-ui::bubble-content>Reply one.</x-ui::bubble-content>
      </x-ui::bubble>
      <x-ui::bubble align="end" variant="secondary">
        <x-ui::bubble-content>Reply two, with a longer line to show wrapping inside the group.</x-ui::bubble-content>
      </x-ui::bubble>
    </x-ui::bubble-group>
  </div>
</div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex flex-col gap-6">
  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Incoming group</p>
    <x-ui::bubble-group>
      <x-ui::bubble>
        <x-ui::bubble-content>First message in the group.</x-ui::bubble-content>
      </x-ui::bubble>
      <x-ui::bubble>
        <x-ui::bubble-content>Second message, kept close to the first.</x-ui::bubble-content>
      </x-ui::bubble>
      <x-ui::bubble>
        <x-ui::bubble-content>Third message completes the turn.</x-ui::bubble-content>
      </x-ui::bubble>
    </x-ui::bubble-group>
  </div>

  <div class="space-y-2">
    <p class="text-xs font-medium text-muted-foreground">Outgoing group</p>
    <x-ui::bubble-group>
      <x-ui::bubble align="end" variant="secondary">
        <x-ui::bubble-content>Reply one.</x-ui::bubble-content>
      </x-ui::bubble>
      <x-ui::bubble align="end" variant="secondary">
        <x-ui::bubble-content>Reply two, with a longer line to show wrapping inside the group.</x-ui::bubble-content>
      </x-ui::bubble>
    </x-ui::bubble-group>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'bubble',
  'title' => 'x-ui::bubble',
  'props' => [
    ['variant', 'string', 'default'],
    ['align', 'string', 'start'],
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
