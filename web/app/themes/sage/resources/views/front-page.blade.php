@extends('layouts.landing')

@section('content')
  <?php
    $contentRepository = app(\App\Content\ContentRepository::class);
    $page = $contentRepository->page('home');
    $landingHtml = \Illuminate\Support\Facades\Blade::render(
        (string) ($page['body'] ?? ''),
        [
            'snippets' => $contentRepository->snippets('pages'),
            'codeTitles' => $page['codeTitles'] ?? [],
        ],
    );
  ?>
  {!! $landingHtml !!}
@endsection