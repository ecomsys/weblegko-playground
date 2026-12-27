<div class="space-y-8">
  <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
    Icon renders any Lucide SVG on the server through <code>x-ui::icon</code>. Pass the Lucide name in kebab-case; the component prefixes it with <code>lucide-</code> automatically. The full catalog is provided by <code>mallardduck/blade-lucide-icons</code>; only the requested SVG is read from disk and emitted as inline SVG.
  </p>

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
    title="Search the Lucide catalog"
    description="Type part of an icon name and submit the form. The page renders up to 96 matching icons; the full catalog is not pushed to the browser as one block of SVGs. Click an icon name to open it in the preview panel."
    note="Catalog size is derived from the SVG files installed by Composer, not from a hand-written list.">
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
    title="Preview and copy"
    description="The selected icon is rendered once at a larger size. Use the buttons to copy its name or the Blade call. The preview updates through the preview query parameter."
    note="Copying uses the browser clipboard API; if it is unavailable, select the text manually.">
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
    title="Sizes"
    description="Size comes from Tailwind size utilities. The SVG viewBox stays 24 by 24, so the icon remains sharp at every size."
    note="Prefer size-* over width and height classes for consistent square icons.">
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
    title="Stroke width and colour"
    description="stroke-width is passed as an SVG attribute. Colour comes from currentColor, so text-* utilities change the icon colour."
    note="stroke-width accepts the usual Lucide values such as 1, 1.5, 2 and 2.5.">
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
    title="Accessibility"
    description="Decorative icons receive aria-hidden=&quot;true&quot; by default. Add aria-label for meaningful icons, and title for an accessible name element."
    note="When aria-label is present, aria-hidden becomes false.">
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
    title="Unknown icon"
    description="An unknown name does not throw a fatal error. In debug mode a small HTML comment is emitted; in production nothing is rendered."
    note="Do not substitute an unknown icon with a random one.">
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
    'title' => 'x-ui::icon',
    'description' => 'server-rendered inline SVG from the Lucide catalog.',
    'props' => [
      ['name', 'string', 'required', 'Lucide icon name in kebab-case, with or without the lucide- prefix.'],
      ['class', 'string', 'size-4', 'Merged with the root classes.'],
      ['size', 'string|null', 'null', 'Appends size-{value} to the class list.'],
      ['stroke-width', 'string|null', 'null', 'Passed to the SVG stroke-width attribute.'],
      ['aria-label', 'string|null', 'null', 'Makes the icon available to assistive technology.'],
      ['aria-hidden', 'string|null', 'auto', 'Defaults to true unless aria-label or title is present.'],
      ['title', 'string|null', 'null', 'Creates a title element and accessible name.'],
      ['any attributes', 'attributes', '—', 'Passed to the SVG element, including data-*.'],
    ],
    'events' => [],
    'slots' => [],
    'notes' => '<p>Icon renders an inline <code>&lt;svg&gt;</code> with <code>xmlns</code>, <code>viewBox=&quot;0 0 24 24&quot;</code>, <code>fill=&quot;none&quot;</code>, <code>stroke=&quot;currentColor&quot;</code>, <code>stroke-width=&quot;2&quot;</code>, <code>stroke-linecap=&quot;round&quot;</code> and <code>stroke-linejoin=&quot;round&quot;</code>. The root SVG does not add <code>data-slot</code>; components that need a slot, such as Spinner, set it themselves.</p>
      <p class="mt-2">Catalog: the icon names come from the SVG files installed by <code>mallardduck/blade-lucide-icons</code>. Run <code>wp acorn icons:cache</code> in production to build the manifest and avoid directory scanning. The catalog is not shipped in the JavaScript bundle.</p>
      <p class="mt-2">Errors: unknown names do not throw. In debug mode a short HTML comment is emitted; in production the output is empty. No random fallback icon is used.</p>',
  ])
</div>
