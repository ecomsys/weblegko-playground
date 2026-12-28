<?php
    $slug = get_post_field('post_name', get_post());
    $manifest = require get_theme_file_path('resources/views/playground/manifest.php');
    $label = $slug;
    $groupName = '';
    $contentRepository = app(\App\Content\ContentRepository::class);
    foreach ($manifest as $group => $components) {
        if (isset($components[$slug])) {
            $componentMeta = $components[$slug] ?? $slug;
    $label = is_array($componentMeta) ? ($componentMeta['label'] ?? $slug) : $componentMeta;
            $groupName = $group;
            break;
        }
    }
?>
<div class="space-y-8">
  <div>
    <div class="text-xs font-medium tracking-wide text-muted-foreground uppercase">{{ $contentRepository->groupLabel($groupName) }}</div>
    <h1 class="mt-1 text-3xl font-semibold tracking-tight">{{ $label }}</h1>
  </div>

  @includeIf('playground.demos.' . $slug)
</div>
