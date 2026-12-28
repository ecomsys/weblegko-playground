@php
$c = app(\App\Content\ContentRepository::class)->demo('icon')
@endphp
<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{!! $c['prose']['p1'] !!}</p>

  @php
    $iconDir = base_path('vendor/mallardduck/blade-lucide-icons/resources/svg/icons');
    $allIcons = collect(glob($iconDir . '/*.svg'))
        ->map(fn ($file) => pathinfo($file, PATHINFO_FILENAME))
        ->sort()
        ->values()
        ->all();

    $query = trim((string) request()->query('q', ''));
    $preview = trim((string) request()->query('preview', 'activity'));

    if (! in_array($preview, $allIcons, true)) {
        $preview = 'activity';
    }

    if ($query === '') {
        $matches = $allIcons;
    } else {
        $matches = array_values(array_filter($allIcons, fn ($name) => str_contains($name, $query)));
    }

    $limit = 96;
    $shown = array_slice($matches, 0, $limit);
  @endphp

  <x-playground.example
  id="search-the-lucide-catalog"
  :title="$c['examples']['search-the-lucide-catalog']['title']"
  :description="$c['examples']['search-the-lucide-catalog']['description'] ?? null"
  :note="$c['examples']['search-the-lucide-catalog']['note'] ?? null"
>
    <x-slot:preview>
      <div class="space-y-4">
        <form method="GET" action="{{ home_url('/components/icon/') }}" class="flex flex-col gap-3 sm:flex-row">
          <x-ui::input name="q" value="{{ $query }}" placeholder="Search by icon name, for example arrow, calendar, github" class="sm:max-w-sm" />
          <div class="flex gap-2">
            <x-ui::button type="submit">Search</x-ui::button>
            @if ($query !== '')
              <x-ui::button variant="outline" as="a" href="{{ home_url('/components/icon/') }}">Clear</x-ui::button>
            @endif
          </div>
        </form>
        <p class="text-sm text-muted-foreground">
          Showing {{ count($shown) }} of {{ count($matches) }} matches from {{ count($allIcons) }} available icons.
        </p>
        <div class="grid grid-cols-4 gap-2 sm:grid-cols-6 md:grid-cols-8">
          @foreach ($shown as $iconName)
            @php
    if ($query !== '') {
        $iconUrl = '/components/icon/?preview=' . $iconName . '&q=' . urlencode($query);
    } else {
        $iconUrl = '/components/icon/?preview=' . $iconName;
    }
@endphp
            <a href="{{ home_url($iconUrl) }}"
               class="flex flex-col items-center gap-1 rounded-lg border border-border p-2 text-center transition-colors hover:bg-muted/50 @if($iconName === $preview) bg-muted @endif">
              <x-ui::icon name="{{ $iconName }}" class="size-5" />
              <span class="w-full truncate text-xs text-muted-foreground">{{ $iconName }}</span>
            </a>
          @endforeach
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::icon name="activity" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="preview-and-copy"
  :title="$c['examples']['preview-and-copy']['title']"
  :description="$c['examples']['preview-and-copy']['description'] ?? null"
  :note="$c['examples']['preview-and-copy']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
        <div class="flex size-20 items-center justify-center rounded-xl border border-border bg-card">
          <x-ui::icon name="{{ $preview }}" class="size-10" />
        </div>
        <div class="space-y-2">
          <p class="font-medium">{{ $preview }}</p>
          <p class="text-sm text-muted-foreground">&lt;x-ui::icon name=&quot;{{ $preview }}&quot; /&gt;</p>
          <div class="flex gap-2">
            <x-ui::button size="sm" variant="outline" data-copy="{{ $preview }}">
              Copy name
            </x-ui::button>
            @php($copyBlade = '<' . 'x-ui::icon name="' . $preview . '" /' . '>')
            <x-ui::button size="sm" variant="outline" data-copy="{{ $copyBlade }}">
              Copy Blade call
            </x-ui::button>
          </div>
          <script>
            document.querySelectorAll('[data-copy]').forEach(function (button) {
              button.addEventListener('click', function () {
                var text = button.getAttribute('data-copy');
                if (navigator.clipboard && text) {
                  navigator.clipboard.writeText(text);
                }
              });
            });
          </script>
        </div>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::icon name="activity" class="size-10" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="sizes"
  :title="$c['examples']['sizes']['title']"
  :description="$c['examples']['sizes']['description'] ?? null"
  :note="$c['examples']['sizes']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex items-end gap-4">
        <x-ui::icon name="activity" class="size-3" />
        <x-ui::icon name="activity" class="size-4" />
        <x-ui::icon name="activity" class="size-5" />
        <x-ui::icon name="activity" class="size-6" />
        <x-ui::icon name="activity" class="size-8" />
        <x-ui::icon name="activity" class="size-10" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::icon name="activity" class="size-3" />
<x-ui::icon name="activity" class="size-4" />
<x-ui::icon name="activity" class="size-5" />
<x-ui::icon name="activity" class="size-6" />
<x-ui::icon name="activity" class="size-8" />
<x-ui::icon name="activity" class="size-10" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="stroke-width-and-colour"
  :title="$c['examples']['stroke-width-and-colour']['title']"
  :description="$c['examples']['stroke-width-and-colour']['description'] ?? null"
  :note="$c['examples']['stroke-width-and-colour']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex flex-wrap items-center gap-6">
        <x-ui::icon name="activity" class="size-6" stroke-width="1" />
        <x-ui::icon name="activity" class="size-6" stroke-width="1.5" />
        <x-ui::icon name="activity" class="size-6" stroke-width="2" />
        <x-ui::icon name="activity" class="size-6" stroke-width="2.5" />
        <x-ui::icon name="activity" class="size-6 text-primary" />
        <x-ui::icon name="activity" class="size-6 text-destructive" />
        <x-ui::icon name="activity" class="size-6 text-muted-foreground" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::icon name="activity" class="size-6" stroke-width="1" />
<x-ui::icon name="activity" class="size-6" stroke-width="1.5" />
<x-ui::icon name="activity" class="size-6" stroke-width="2" />
<x-ui::icon name="activity" class="size-6" stroke-width="2.5" />
<x-ui::icon name="activity" class="size-6 text-primary" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="accessibility"
  :title="$c['examples']['accessibility']['title']"
  :description="$c['examples']['accessibility']['description'] ?? null"
  :note="$c['examples']['accessibility']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex items-center gap-4">
        <x-ui::icon name="info" class="size-5 text-muted-foreground" />
        <x-ui::icon name="alert" class="size-5 text-destructive" aria-label="Warning" />
        <x-ui::icon name="mail" class="size-5" title="Email" />
        <x-ui::icon name="mail" class="size-5" aria-label="Email" title="Send email" />
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::icon name="info" />
<x-ui::icon name="alert" aria-label="Warning" />
<x-ui::icon name="mail" title="Email" />
<x-ui::icon name="mail" aria-label="Email" title="Send email" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  <x-playground.example
  id="unknown-icon"
  :title="$c['examples']['unknown-icon']['title']"
  :description="$c['examples']['unknown-icon']['description'] ?? null"
  :note="$c['examples']['unknown-icon']['note'] ?? null"
>
    <x-slot:preview>
      <div class="flex items-center gap-3">
        <span class="text-sm text-muted-foreground">Result:</span>
        <x-ui::icon name="not-a-real-icon" class="size-5" />
        <span class="text-sm text-muted-foreground">(empty output in production)</span>
      </div>
    </x-slot:preview>
    <x-slot:code>
@verbatim
<x-ui::icon name="not-a-real-icon" />
@endverbatim
    </x-slot:code>
  </x-playground.example>

  @include('playground.partials.api', [
  'demo' => 'icon',
  'title' => 'x-ui::icon',
  'props' => [
    ['name', 'string', 'required'],
    ['class', 'string', 'size-4'],
    ['size', 'string|null', 'null'],
    ['stroke-width', 'string|null', 'null'],
    ['aria-label', 'string|null', 'null'],
    ['aria-hidden', 'string|null', 'auto'],
    ['title', 'string|null', 'null'],
    ['any attributes', 'attributes', '—'],
  ],
  'events' => [
  ],
  'slots' => [
  ],
])
</div>
