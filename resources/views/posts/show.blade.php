@extends('layouts.app')
@section('title', $post->title)
@section('description', $post->excerpt)

@section('content')
<article class="container-page max-w-3xl py-8 sm:py-12">
    <a href="{{ route('posts.index', ['tipe' => $post->type]) }}" class="text-sm underline">&larr; {{ $post->type_label }}</a>
    <h1 class="mb-2 mt-4 text-3xl font-bold sm:text-4xl">{{ $post->title }}</h1>
    <p class="mb-6 text-neutral-500">{{ $post->published_at->translatedFormat('d F Y') }}</p>
    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="mb-6 max-h-96 w-full object-cover">
    <div class="space-y-4 text-lg text-neutral-800">{!! nl2br(e($post->body)) !!}</div>
</article>
@endsection
