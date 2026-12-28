@php
$c = app(\App\Content\ContentRepository::class)->demo('direction')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="left-to-right-and-right-to-left-panels"
  :title="$c['examples']['left-to-right-and-right-to-left-panels']['title']"
  :description="$c['examples']['left-to-right-and-right-to-left-panels']['description'] ?? null"
  :note="$c['examples']['left-to-right-and-right-to-left-panels']['note'] ?? null"
>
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
  id="nested-direction"
  :title="$c['examples']['nested-direction']['title']"
  :description="$c['examples']['nested-direction']['description'] ?? null"
  :note="$c['examples']['nested-direction']['note'] ?? null"
>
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
  id="interactive-direction-toggle"
  :title="$c['examples']['interactive-direction-toggle']['title']"
  :description="$c['examples']['interactive-direction-toggle']['description'] ?? null"
  :note="$c['examples']['interactive-direction-toggle']['note'] ?? null"
>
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
  'demo' => 'direction',
  'title' => 'x-ui::direction',
  'props' => [
    ['dir', 'string', 'ltr'],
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
