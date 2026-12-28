@extends('layouts.app')

@section('content')
  <?php
    $post = get_post();
    $slug = $post ? $post->post_name : '';
    $parentSlug = $post && $post->post_parent ? get_post_field('post_name', $post->post_parent) : '';
    $contentRepository = app(\App\Content\ContentRepository::class);
  ?>
  @if (is_front_page())
    @include('playground.index')
  @elseif ($parentSlug === 'components')
    @include('playground.component')
  @elseif ($parentSlug === 'docs' && $contentRepository->hasDocs($slug))
    @include('playground.docs.show')
  @elseif (view()->exists("playground.{$slug}"))
    @include("playground.{$slug}")
  @else
    <h1 class="text-2xl font-semibold tracking-tight">{{ get_the_title() }}</h1>
    <div class="prose mt-4">{!! get_the_content() !!}</div>
  @endif
@endsection
