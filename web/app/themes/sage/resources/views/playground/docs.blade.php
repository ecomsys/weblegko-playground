@php
  $manifest = require get_theme_file_path('resources/views/playground/manifest.php');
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
    <div class="text-xs font-medium tracking-wide text-muted-foreground uppercase">Documentation</div>
    <h1 class="text-3xl font-semibold tracking-tight text-foreground">Documentation</h1>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      Read the guides in order, or open a specific topic from the list. The component catalog is available at
      <a href="{{ home_url('/components/') }}" class="font-medium text-foreground underline underline-offset-4">/components/</a>.
    </p>
  </header>

  @foreach ($docGroups as $group => $items)
    <section class="space-y-3">
      <h2 class="text-base font-semibold tracking-tight text-foreground">{{ $group }}</h2>
      <div class="grid gap-3 sm:grid-cols-2">
        @foreach ($items as $slug => $meta)
          <a href="{{ home_url($meta['url']) }}" class="flex items-center gap-2 rounded-xl border border-border bg-muted/30 p-3 text-sm font-medium text-foreground transition-colors hover:bg-muted/50">
            <x-ui::icon name="{{ $meta['icon'] ?? 'book-open' }}" class="size-4" />
            {{ $meta['label'] ?? $slug }}
          </a>
        @endforeach
      </div>
    </section>
  @endforeach
</div>
