<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Bubble is the visible message surface. It supports alignment, variants, grouped messages and reaction clusters. The examples below use the existing public API only: <code>x-ui::bubble</code>, <code>x-ui::bubble-group</code>, <code>x-ui::bubble-content</code> and <code>x-ui::bubble-reactions</code>.
  </p>

  <x-playground.example
    title="Conversation"
    description="A realistic fragment of a two-person conversation. Incoming messages stay on the left, outgoing messages stay on the right, and consecutive messages from one sender are grouped."
    note="Reaction clusters are placed on individual messages. The outer spacing leaves room for the absolutely positioned clusters.">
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
    title="Message variants"
    description="Each supported Bubble variant in a separate, readable row. Variant names are shown as plain labels rather than mixed into one conversation."
    note="Ghost removes the surface and the 80% max-width limit.">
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
    title="Reactions"
    description="BubbleReactions is an absolutely positioned cluster. It can be placed on the top or bottom and aligned to either side."
    note="The chips are slot content. Active styling is applied to that content because BubbleReactions has no active-state prop.">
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
    title="Bubble groups"
    description="Multiple bubbles from one sender can be grouped. The group keeps consistent spacing, while separate groups create clearer turn boundaries."
    note="Outgoing bubbles use align=end individually; the group itself remains a simple flex column.">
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
    'title' => 'x-ui::bubble',
    'description' => 'message bubble with variants, alignment, groups and reactions.',
    'props' => [
      ['variant', 'string', "default", "default, secondary, muted, tinted, outline, ghost or destructive."],
      ['align', 'string', "start", "start or end. Affects self alignment."],
      ['class', 'string', '—', 'Merged with the root classes.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Bubble Content and Bubble Reactions.'],
    ],
    'notes' => '<p class="font-medium text-foreground">Subcomponents</p>
      <ul class="mt-2 list-disc list-inside space-y-1">
        <li><code>x-ui::bubble-group</code> — wrapper with <code>flex flex-col gap-2</code> for a conversation.</li>
        <li><code>x-ui::bubble-content</code> — the visible surface; props <code>variant</code> and <code>align</code> mirror Bubble. It can be a button or anchor.</li>
        <li><code>x-ui::bubble-reactions</code> — props <code>side</code> (top/bottom) and <code>align</code> (start/end); absolutely positioned cluster.</li>
      </ul>
      <p class="mt-2">A11y: Bubble has no role; use Message or list semantics around it. Bubble Content as button/anchor handles focus and keyboard. Reactions are decorative unless they contain buttons. Colour variants rely on theme tokens and adapt to dark mode.</p>
      <p class="mt-2">Limitations: max width is 80% of the container; ghost variant removes the surface and max width. Reactions are absolutely positioned and can overlap adjacent content, so surrounding spacing must account for them. Bubble is inline layout and is not portaled.</p>',
  ])
</div>
