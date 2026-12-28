@php
  $slug = get_post_field('post_name', get_post());
  $contentRepository = app(\App\Content\ContentRepository::class);
  $page = $contentRepository->docs((string) $slug);
  $docsHtml = \Illuminate\Support\Facades\Blade::render(
      (string) ($page['body'] ?? ''),
      [
          'snippets' => $contentRepository->snippets('docs'),
          'codeTitles' => $page['codeTitles'] ?? [],
      ],
  );
@endphp
<x-playground.docs-page :title="$page['title'] ?? get_the_title()" :description="$page['description'] ?? null">
  {!! $docsHtml !!}
</x-playground.docs-page>
