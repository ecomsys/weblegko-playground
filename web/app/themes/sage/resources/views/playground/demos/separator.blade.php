@php
$c = app(\App\Content\ContentRepository::class)->demo('separator')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  <x-playground.example
  id="horizontal-separator"
  :title="$c['examples']['horizontal-separator']['title']"
  :description="$c['examples']['horizontal-separator']['description'] ?? null"
  :note="$c['examples']['horizontal-separator']['note'] ?? null"
>
    <x-slot:preview>
      <div class="w-full max-w-md space-y-4 rounded-xl border border-border p-4">
        <div class="text-sm font-medium">Profile</div>
        <p class="text-sm text-muted-foreground">Manage your public name, photo and bio.</p>
        <x-ui::separator />
        <div class="text-sm font-medium">Preferences</div>
        <p class="text-sm text-muted-foreground">Choose language, timezone and theme.</p>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="w-full max-w-md space-y-4 rounded-xl border border-border p-4">
  <div class="text-sm font-medium">Profile</div>
  <p class="text-sm text-muted-foreground">Manage your public name, photo and bio.</p>
  <x-ui::separator />
  <div class="text-sm font-medium">Preferences</div>
  <p class="text-sm text-muted-foreground">Choose language, timezone and theme.</p>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="vertical-separator"
  :title="$c['examples']['vertical-separator']['title']"
  :description="$c['examples']['vertical-separator']['description'] ?? null"
  :note="$c['examples']['vertical-separator']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex h-8 items-center gap-3 text-sm">
        <span>Left</span>
        <x-ui::separator orientation="vertical" />
        <span>Middle</span>
        <x-ui::separator orientation="vertical" />
        <span>Right</span>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex h-8 items-center gap-3 text-sm">
  <span>Left</span>
  <x-ui::separator orientation="vertical" />
  <span>Middle</span>
  <x-ui::separator orientation="vertical" />
  <span>Right</span>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="in-a-menu-or-toolbar"
  :title="$c['examples']['in-a-menu-or-toolbar']['title']"
  :description="$c['examples']['in-a-menu-or-toolbar']['description'] ?? null"
  :note="$c['examples']['in-a-menu-or-toolbar']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex w-full max-w-sm flex-wrap items-center gap-2 rounded-lg border border-border p-2 text-sm">
        <x-ui::button variant="ghost" size="sm">Cut</x-ui::button>
        <x-ui::button variant="ghost" size="sm">Copy</x-ui::button>
        <x-ui::separator orientation="vertical" class="mx-1 h-4 my-auto" />
        <x-ui::button variant="ghost" size="sm">Paste</x-ui::button>
        <x-ui::separator orientation="vertical" class="mx-1 h-4 my-auto" />
        <x-ui::button variant="ghost" size="sm" class="text-destructive">Delete</x-ui::button>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<div class="flex w-full max-w-sm flex-wrap items-center gap-2 rounded-lg border border-border p-2 text-sm">
  <x-ui::button variant="ghost" size="sm">Cut</x-ui::button>
  <x-ui::button variant="ghost" size="sm">Copy</x-ui::button>
  <x-ui::separator orientation="vertical" class="mx-1 h-4 my-auto" />
  <x-ui::button variant="ghost" size="sm">Paste</x-ui::button>
  <x-ui::separator orientation="vertical" class="mx-1 h-4 my-auto" />
  <x-ui::button variant="ghost" size="sm" class="text-destructive">Delete</x-ui::button>
</div>
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'separator',
  'title' => 'x-ui::separator',
  'props' => [
    ['orientation', 'string', 'horizontal'],
    ['class', 'string', '—'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
  ],
])
</div>
