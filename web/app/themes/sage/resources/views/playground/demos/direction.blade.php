<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Direction sets the text direction for a subtree. Wrap content in Direction with dir=&quot;ltr&quot; (default) or dir=&quot;rtl&quot; to switch reading direction, text alignment and logical spacing for that part of the page. Use it for Arabic, Hebrew or Persian interfaces and for isolated RTL content inside an LTR layout. The root uses display: contents, so it adds no box of its own.
  </p>

  <x-playground.example
    title="Left-to-right and right-to-left panels"
    description="Each panel is a normal bordered container with Direction inside it. In the LTR panel the text starts on the left and the buttons follow left to right; in the RTL panel the text starts on the right and the buttons are mirrored because logical properties and flex direction follow dir."
    note="Direction is display: contents, so it cannot carry the visible border or padding itself — put those classes on the surrounding element, as done here.">
    <x-slot:preview>
      <div class="grid w-full gap-4 md:grid-cols-2">
        <div class="rounded-xl border border-border p-4">
          <x-ui::direction dir="ltr" class="grid gap-3">
            <div class="text-sm font-medium">Left to right (LTR)</div>
            <p class="text-sm text-muted-foreground">Text starts on the left. This is the default direction.</p>
            <div class="flex gap-2">
              <x-ui::button size="sm">First</x-ui::button>
              <x-ui::button size="sm" variant="outline">Second</x-ui::button>
            </div>
          </x-ui::direction>
        </div>
        <div class="rounded-xl border border-border p-4">
          <x-ui::direction dir="rtl" class="grid gap-3">
            <div class="text-sm font-medium">Right to left (RTL)</div>
            <p class="text-sm text-muted-foreground">النص يبدأ من اليمين. Set dir=&quot;rtl&quot; to mirror layout and alignment.</p>
            <div class="flex gap-2">
              <x-ui::button size="sm">الأول</x-ui::button>
              <x-ui::button size="sm" variant="outline">الثاني</x-ui::button>
            </div>
          </x-ui::direction>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="grid w-full gap-4 md:grid-cols-2">
  <div class="rounded-xl border border-border p-4">
    <x-ui::direction dir="ltr" class="grid gap-3">
      <div class="text-sm font-medium">Left to right (LTR)</div>
      <p class="text-sm text-muted-foreground">Text starts on the left. This is the default direction.</p>
      <div class="flex gap-2">
        <x-ui::button size="sm">First</x-ui::button>
        <x-ui::button size="sm" variant="outline">Second</x-ui::button>
      </div>
    </x-ui::direction>
  </div>
  <div class="rounded-xl border border-border p-4">
    <x-ui::direction dir="rtl" class="grid gap-3">
      <div class="text-sm font-medium">Right to left (RTL)</div>
      <p class="text-sm text-muted-foreground">النص يبدأ من اليمين. Set dir=&quot;rtl&quot; to mirror layout and alignment.</p>
      <div class="flex gap-2">
        <x-ui::button size="sm">الأول</x-ui::button>
        <x-ui::button size="sm" variant="outline">الثاني</x-ui::button>
      </div>
    </x-ui::direction>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Nested direction"
    description="Direction can be nested: a Direction with dir=&quot;ltr&quot; inside an RTL container restores left-to-right direction for a code snippet, a phone number or an embedded widget while the surrounding page stays RTL."
    note="Nested dir attributes are standard HTML behavior; the component simply renders the dir attribute on a display: contents wrapper.">
    <x-slot:preview>
      <div dir="rtl" class="w-full max-w-md rounded-xl border border-border p-4">
        <div class="space-y-2">
          <p class="text-sm font-medium">حساب المستخدم</p>
          <p class="text-sm text-muted-foreground">رقم الهاتف أدناه يبقى من اليسار إلى اليمين.</p>
          <x-ui::direction dir="ltr" class="inline-flex">
            <span dir="ltr" class="rounded-md bg-muted px-2 py-1 font-mono text-sm">+1 (555) 010-2030</span>
          </x-ui::direction>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div dir="rtl" class="w-full max-w-md rounded-xl border border-border p-4">
  <div class="space-y-2">
    <p class="text-sm font-medium">حساب المستخدم</p>
    <p class="text-sm text-muted-foreground">رقم الهاتف أدناه يبقى من اليسار إلى اليمين.</p>
    <x-ui::direction dir="ltr" class="inline-flex">
      <span dir="ltr" class="rounded-md bg-muted px-2 py-1 font-mono text-sm">+1 (555) 010-2030</span>
    </x-ui::direction>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
    title="Interactive direction toggle"
    description="For runtime switching, bind the dir attribute on a normal container with Alpine. The direction changes immediately and text alignment and flex order follow without a reload. Direction itself is a static wrapper and has no JavaScript state."
    note="Use x-bind:dir for dynamic changes and x-ui::direction for static subtrees. Both set the native dir attribute, so children follow standard HTML rules.">
    <x-slot:preview>
      <div class="rounded-xl border border-border p-4" x-data="{ rtl: false }" x-bind:dir="rtl ? 'rtl' : 'ltr'">
        <div class="flex items-center justify-between gap-3">
          <div>
            <div class="text-sm font-medium">Interactive direction toggle</div>
            <div class="text-sm text-muted-foreground" x-text="rtl ? 'Current: RTL' : 'Current: LTR'"></div>
          </div>
          <x-ui::button variant="outline" size="sm" x-on:click="rtl = !rtl" x-text="rtl ? 'Switch to LTR' : 'Switch to RTL'"></x-ui::button>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="rounded-xl border border-border p-4" x-data="{ rtl: false }" x-bind:dir="rtl ? 'rtl' : 'ltr'">
  <div class="flex items-center justify-between gap-3">
    <div>
      <div class="text-sm font-medium">Interactive direction toggle</div>
      <div class="text-sm text-muted-foreground" x-text="rtl ? 'Current: RTL' : 'Current: LTR'"></div>
    </div>
    <x-ui::button variant="outline" size="sm" x-on:click="rtl = !rtl" x-text="rtl ? 'Switch to LTR' : 'Switch to RTL'"></x-ui::button>
  </div>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
    'title' => 'x-ui::direction',
    'description' => 'sets the text direction for a subtree.',
    'props' => [
      ['dir', 'string', "ltr", "ltr or rtl. Any other value is written to the dir attribute as given."],
      ['class', 'string', '—', 'Merged with the root classes; the root is display: contents, so box styles on it have no visual effect.'],
      ['any attributes', 'attributes', '—', 'Passed to the root element.'],
    ],
    'events' => [],
    'slots' => [
      ['default', 'Content whose direction should follow dir.'],
    ],
    'notes' => '<p>The root is a <code>div</code> with <code>data-slot=&quot;direction&quot;</code>, <code>dir=&quot;…&quot;</code> and class <code>contents</code>. It has no JavaScript, no state and no events. It sets the browser-native <code>dir</code> attribute, which controls text direction, alignment (start/end), flex and grid row direction, scrollbar side and form control alignment for all descendants.</p>
      <p class="mt-2">Usage notes: because the root is <code>display: contents</code>, it generates no box — give borders, padding, background and grid classes to a parent element and wrap that content in Direction. The default is <code>dir=&quot;ltr&quot;</code>; pass <code>dir=&quot;rtl&quot;</code> for right-to-left content. Nested Direction components work as normal nested HTML <code>dir</code> attributes. For server-side language switching set <code>dir</code> on the page <code>html</code> or layout wrapper; Direction is useful for a part of the page or for isolated values such as phone numbers or code.</p>
      <p class="mt-2">Dynamic values: Direction renders a static attribute; for runtime toggling use <code>x-bind:dir</code> on a normal container (see the interactive example) or re-render the component. Direction does not set <code>lang</code>; add <code>lang=&quot;ar&quot;</code> or similar on the content element for screen-reader pronunciation.</p>
      <p class="mt-2">Limitations: the component is a thin wrapper around the native <code>dir</code> attribute, not a translation or i18n system. Logical Tailwind utilities (ms-*, me-*, ps-*, pe-*, start-*, end-*, text-start/text-end) respect direction automatically; physical utilities such as ml-* and text-left do not. Third-party widgets that set their own <code>dir</code> override this subtree. Floating panels are portaled to the end of body, outside the Direction wrapper, so a portaled panel does not inherit a subtree RTL direction unless you set <code>dir</code> on that panel or on the document; inline panels keep the surrounding direction.</p>',
  ])
</div>
