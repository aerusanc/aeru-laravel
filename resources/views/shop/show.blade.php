@extends('layouts.app')
@section('title', $product->name)
@section('description', \Illuminate\Support\Str::limit($product->description, 150))

@section('content')
<div class="container-page py-6 sm:py-10">
    <nav class="mb-5 text-sm text-neutral-500">
        <a href="{{ route('home') }}" class="hover:underline">Beranda</a> /
        @if ($product->category)
            <a href="{{ route('shop.category', $product->category) }}" class="hover:underline">{{ $product->category->name }}</a> /
        @endif
        <span class="text-black">{{ $product->name }}</span>
    </nav>

    <div class="grid gap-8 lg:grid-cols-2 lg:gap-12">
        <div class="border bg-white">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="mx-auto max-h-[80vh] w-full object-contain">
        </div>

        <div>
            <span class="inline-block bg-black px-2 py-0.5 text-xs font-bold tracking-wide text-white">{{ strtoupper($product->badge) }}</span>
            <h1 class="mt-3 text-3xl font-bold sm:text-4xl">{{ $product->name }}</h1>
            <p class="mt-2 text-2xl">{{ rupiah($product->price) }}</p>
            <p class="mt-1 text-sm {{ $product->in_stock ? 'text-neutral-500' : 'font-bold text-red-600' }}">
                {{ $product->in_stock ? "Stok tersedia: {$product->stock} pcs" : 'Stok habis' }}
            </p>

            <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-6 space-y-5">
                @csrf
                <div>
                    <p class="label">Pilih Ukuran</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($product->available_sizes as $size)
                            <label class="cursor-pointer">
                                <input type="radio" name="size" value="{{ $size }}" class="peer sr-only" @checked(old('size') === $size)>
                                <span class="flex h-11 min-w-12 items-center justify-center border border-black px-3 transition hover:bg-neutral-100 peer-checked:bg-black peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-offset-2">{{ $size }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('size') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label" for="qty">Jumlah</label>
                    <input id="qty" type="number" name="qty" value="1" min="1" max="{{ max($product->stock, 1) }}" class="input !w-24">
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <button type="submit" name="beli_sekarang" value="1" class="btn flex-1" @disabled(! $product->in_stock)>BELI SEKARANG</button>
                    <button type="submit" class="btn-outline flex-1" @disabled(! $product->in_stock)>+ KERANJANG</button>
                </div>
            </form>

            <div class="mt-8 space-y-4 border-t pt-6">
                <h2 class="text-xl font-bold">Informasi Produk</h2>
                @if ($product->description)
                    <p class="text-neutral-700">{{ $product->description }}</p>
                @endif
                @if (! empty($product->details))
                    <ul class="list-inside list-disc space-y-1 text-neutral-700">
                        @foreach ($product->details as $detail)
                            <li>{{ $detail }}</li>
                        @endforeach
                    </ul>
                @endif
                <p class="text-neutral-700">
                    @if ($product->color) Warna: {{ $product->color }}<br> @endif
                    @if ($product->product_code) Kode produk: {{ $product->product_code }}<br> @endif
                    @if ($product->material) Bahan: {{ $product->material }} @endif
                </p>
            </div>

            <a href="https://wa.me/{{ wa_number(config('shop.whatsapp')) }}?text={{ rawurlencode('Halo Aeru Studio, saya tertarik dengan ' . $product->name . '. Apakah masih tersedia?') }}"
               target="_blank" rel="noopener noreferrer" class="btn-wa mt-6 w-full sm:w-auto">Tanya via WhatsApp</a>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-16">
            <h2 class="mb-6 text-2xl font-bold">Produk Terkait</h2>
            <div class="grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-4">
                @foreach ($related as $item)
                    @include('partials.product-card', ['product' => $item])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
