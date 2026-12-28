@php
  $contentRepository = app(\App\Content\ContentRepository::class);
  $manifest = require get_theme_file_path('resources/views/playground/manifest.php');
  $navigation = $contentRepository->navigation();
  $docGroups = [];
  foreach ($manifest as $group => $items) {
      foreach ($items as $slug => $meta) {
          if (is_array($meta) && isset($meta['url']) && str_starts_with($meta['url'], '/docs/')) {
              $docGroups[$group][$slug] = $meta;
          }
      }
  }
@endphp

<div class="space-y-8">
  <header class="space-y-2 border-b border-border pb-6">
    <div class="text-xs font-medium tracking-wide text-muted-foreground uppercase">{{ __('Documentation', 'sage') }}</div>
    <h1 class="text-3xl font-semibold tracking-tight text-foreground">{{ __('Documentation', 'sage') }}</h1>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      {{ __('Read the guides in order, or open a specific topic from the list. The component catalog is available at', 'sage') }}
      <a href="{{ \App\Support\PlaygroundUrls::components() }}" class="font-medium text-foreground underline underline-offset-4">/components/</a>.
    </p>
  </header>

  @foreach ($docGroups as $group => $items)
    <section class="space-y-3">
      <h2 class="text-base font-semibold tracking-tight text-foreground">{{ $navigation['groups'][$group] ?? $group }}</h2>
      <div class="grid gap-3 sm:grid-cols-2">
        @foreach ($items as $slug => $meta)
          <a href="{{ \App\Support\PlaygroundUrls::docs($slug) }}" class="flex items-center gap-2 rounded-xl border border-border bg-muted/30 p-3 text-sm font-medium text-foreground transition-colors hover:bg-muted/50">
            <x-ui::icon name="{{ $meta['icon'] ?? 'book-open' }}" class="size-4" />
            {{ $contentRepository->docLabel($slug, $meta['label'] ?? $slug) }}
          </a>
        @endforeach
      </div>
    </section>
  @endforeach
</div>
