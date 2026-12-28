@php
  $contentRepository = app(\App\Content\ContentRepository::class);
  $playgroundManifest = require get_theme_file_path('resources/views/playground/manifest.php');
  $navigation = $contentRepository->navigation();
  $componentGroups = [];
  foreach ($playgroundManifest as $group => $items) {
      $hasUrl = false;
      foreach ($items as $meta) {
          if (is_array($meta) && isset($meta['url'])) {
              $hasUrl = true;
              break;
          }
      }
      if (! $hasUrl) {
          $componentGroups[$group] = $items;
      }
  }
@endphp

<div class="space-y-8">
  <header class="space-y-2 border-b border-border pb-6">
    <div class="text-xs font-medium tracking-wide text-muted-foreground uppercase">{{ __('Catalog', 'sage') }}</div>
    <h1 class="text-3xl font-semibold tracking-tight text-foreground">{{ __('Components', 'sage') }}</h1>
    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
      {{ __('Every component has a page with examples, Preview and Code tabs, and an API Reference. Open a component to see its props, slots, events and accessibility notes.', 'sage') }}
    </p>
  </header>

  @foreach ($componentGroups as $group => $components)
    <section class="space-y-3">
      <h2 class="text-sm font-medium text-muted-foreground">{{ $navigation['groups'][$group] ?? $group }}</h2>
      <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($components as $slug => $meta)
          @php($label = is_array($meta) ? ($meta['label'] ?? $slug) : $meta)
          @php($icon = is_array($meta) ? ($meta['icon'] ?? 'box') : 'box')
          <a href="{{ \App\Support\PlaygroundUrls::component($slug) }}" class="flex items-center gap-2 rounded-xl border border-border bg-card p-3 text-sm font-medium text-card-foreground transition-colors hover:bg-muted/50">
            <x-ui::icon name="{{ $icon }}" class="size-4" />
            {{ $label }}
          </a>
        @endforeach
      </div>
    </section>
  @endforeach
</div>
