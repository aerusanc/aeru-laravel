@extends('layouts.app')
@section('title', $title)

@section('content')
<div class="container-page py-8 sm:py-12">
    <h1 class="mb-2 text-3xl font-bold sm:text-4xl">{{ $title }}</h1>
    <p class="mb-6 max-w-2xl text-lg text-neutral-700">{{ $subtitle }}</p>

    <form method="GET" class="mb-8 flex flex-wrap items-center gap-3 border-y py-4">
        <label class="flex items-center gap-2 text-sm font-bold">Jenis
            <select name="jenis" class="input !w-auto" onchange="this.form.submit()">
                <option value="">Semua</option>
                <option value="Sports" @selected(request('jenis') === 'Sports')>Sports</option>
                <option value="Fashion" @selected(request('jenis') === 'Fashion')>Fashion</option>
            </select>
        </label>
        <label class="flex items-center gap-2 text-sm font-bold">Urutkan
            <select name="urut" class="input !w-auto" onchange="this.form.submit()">
                <option value="terbaru" @selected(request('urut', 'terbaru') === 'terbaru')>Terbaru</option>
                <option value="termurah" @selected(request('urut') === 'termurah')>Harga terendah</option>
                <option value="termahal" @selected(request('urut') === 'termahal')>Harga tertinggi</option>
            </select>
        </label>
        <span class="ml-auto text-sm text-neutral-500">{{ $products->total() }} produk</span>
    </form>

    @if ($products->isEmpty())
        <p class="py-16 text-center text-neutral-500">Belum ada produk di kategori ini.</p>
    @else
        <div class="grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
        {{ $products->links() }}
    @endif
</div>
@endsection
