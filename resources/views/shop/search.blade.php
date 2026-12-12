@extends('layouts.app')
@section('title', 'Pencarian')

@section('content')
<div class="container-page py-8 sm:py-12">
    <h1 class="mb-6 text-3xl font-bold">Pencarian</h1>
    <form action="{{ route('search') }}" method="GET" class="mb-8 flex gap-2">
        <input type="search" name="q" value="{{ $q }}" placeholder="Ketik nama produk…" class="input" autofocus>
        <button class="btn">Cari</button>
    </form>

    @if ($q === '')
        <p class="py-10 text-center text-neutral-500">Masukkan kata kunci untuk mencari produk.</p>
    @elseif ($products->isEmpty())
        <p class="py-10 text-center text-neutral-500">Tidak ada produk untuk “{{ $q }}”.</p>
    @else
        <p class="mb-6 text-neutral-600">{{ $products->total() }} hasil untuk “{{ $q }}”</p>
        <div class="grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
        {{ $products->links() }}
    @endif
</div>
@endsection
