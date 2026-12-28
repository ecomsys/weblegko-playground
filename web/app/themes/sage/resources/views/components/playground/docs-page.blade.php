@props(['title', 'description' => null])

@php
  $contentRepository = app(\App\Content\ContentRepository::class);
  $manifest = require get_theme_file_path('resources/views/playground/manifest.php');
  $docs = [];
  foreach ($manifest as $group => $items) {
      foreach ($items as $slug => $meta) {
          if (is_array($meta) && isset($meta['url']) && str_starts_with($meta['url'], '/docs/')) {
              $docs[] = [
                  'slug' => $slug,
                  'label' => $contentRepository->docLabel($slug, $meta['label'] ?? $slug),
                  'url' => \App\Support\PlaygroundUrls::docs($slug),
              ];
          }
      }
  }
  $currentSlug = get_post_field('post_name', get_post());
  $currentIndex = null;
  foreach ($docs as $index => $doc) {
      if ($doc['slug'] === $currentSlug) {
          $currentIndex = $index;
          break;
      }
  }
  $prev = $currentIndex !== null && $currentIndex > 0 ? $docs[$currentIndex - 1] : null;
  $next = $currentIndex !== null && $currentIndex < count($docs) - 1 ? $docs[$currentIndex + 1] : null;
@endphp

<article class="space-y-8">
  <header class="space-y-2 border-b border-border pb-6">
    <div class="text-xs font-medium tracking-wide text-muted-foreground uppercase">{{ __('Documentation', 'sage') }}</div>
    <h1 class="text-3xl font-semibold tracking-tight text-foreground">{{ $title }}</h1>
    @if ($description)
      <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">{{ $description }}</p>
    @endif
  </header>

  <div class="space-y-8">
    {{ $slot }}
  </div>

  @if ($prev || $next)
    <nav aria-label="{{ __('Documentation pages', 'sage') }}" class="grid gap-3 border-t border-border pt-6 sm:grid-cols-2">
      @if ($prev)
        <a href="{{ $prev['url'] }}" class="group rounded-xl border border-border p-3 transition-colors hover:bg-muted/50">
          <span class="text-xs text-muted-foreground">{{ __('Previous', 'sage') }}</span>
          <span class="mt-1 block text-sm font-medium text-foreground group-hover:underline">{{ $prev['label'] }}</span>
        </a>
      @else
        <div></div>
      @endif
      @if ($next)
        <a href="{{ $next['url'] }}" class="group rounded-xl border border-border p-3 transition-colors hover:bg-muted/50 sm:text-right">
          <span class="text-xs text-muted-foreground">{{ __('Next', 'sage') }}</span>
          <span class="mt-1 block text-sm font-medium text-foreground group-hover:underline">{{ $next['label'] }}</span>
        </a>
      @endif
    </nav>
  @endif
</article>
