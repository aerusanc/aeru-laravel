@extends('layouts.app')
@section('title', $tipe ? \App\Models\Post::TYPES[$tipe] : 'Berita')

@section('content')
<div class="container-page py-8 sm:py-12">
    <h1 class="mb-6 text-3xl font-bold sm:text-4xl">{{ $tipe ? \App\Models\Post::TYPES[$tipe] : 'Berita & Promosi' }}</h1>
    <div class="mb-8 flex flex-wrap gap-2">
        <a href="{{ route('posts.index') }}" class="{{ ! $tipe ? 'btn' : 'btn-outline' }} !py-2">Semua</a>
        @foreach (\App\Models\Post::TYPES as $key => $label)
            <a href="{{ route('posts.index', ['tipe' => $key]) }}" class="{{ $tipe === $key ? 'btn' : 'btn-outline' }} !py-2">{{ $label }}</a>
        @endforeach
    </div>

    @if ($posts->isEmpty())
        <p class="py-16 text-center text-neutral-500">Belum ada artikel.</p>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <a href="{{ route('posts.show', $post) }}" class="group flex flex-col bg-white shadow-lg">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" class="h-52 w-full object-cover">
                    <div class="flex flex-1 flex-col p-5">
                        <p class="mb-1 text-xs font-bold tracking-wide text-neutral-500">{{ strtoupper($post->type_label) }} · {{ $post->published_at->translatedFormat('d M Y') }}</p>
                        <h2 class="mb-2 text-xl font-bold group-hover:underline">{{ $post->title }}</h2>
                        <p class="text-neutral-600">{{ $post->excerpt }}</p>
                    </div>
                </a>
            @endforeach
        </div>
        {{ $posts->links() }}
    @endif
</div>
@endsection
