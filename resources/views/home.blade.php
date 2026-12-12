@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
{{-- Banner --}}
<section>
    <img src="{{ asset('assets/banner.jpg') }}" alt="Aeru Studio Sport Collection" class="h-[320px] w-full object-cover sm:h-[480px] md:h-[640px] lg:h-[760px]">
    <div class="container-page py-10 text-center">
        <h2 class="mb-3 text-3xl font-bold sm:text-4xl">Lihat Koleksi Terbaru Kami!</h2>
        <p class="mb-6 text-lg text-neutral-700">Jelajahi produk terbaru di dunia olahraga dan fashion.</p>
        <a href="#produk" class="btn">Belanja Sekarang</a>
    </div>
</section>

{{-- Produk --}}
<section id="produk" class="container-page scroll-mt-20 py-8" x-data="{ tab: 'New' }">
    <h1 class="mb-6 text-center text-3xl font-bold">Our Products</h1>

    <div class="mb-6 flex items-center gap-6 text-2xl">
        <button type="button" @click="tab = 'New'" :class="tab === 'New' ? 'border-b-2 border-black font-bold' : 'text-neutral-500'">New</button>
        <button type="button" @click="tab = 'Best Seller'" :class="tab === 'Best Seller' ? 'border-b-2 border-black font-bold' : 'text-neutral-500'">Best Seller</button>
        <a href="{{ route('shop.index') }}" class="ml-auto text-base underline">Lihat semua</a>
    </div>

    @foreach (['New' => $newProducts, 'Best Seller' => $bestSellers] as $label => $list)
        <div x-show="tab === '{{ $label }}'" @if ($label !== 'New') x-cloak @endif
             x-data="{ scroll(dir) { $refs.row.scrollBy({ left: dir * $refs.row.clientWidth * 0.8, behavior: 'smooth' }) } }" class="relative">
            @if ($list->isEmpty())
                <p class="py-10 text-center text-neutral-500">Belum ada produk pada kategori ini.</p>
            @else
                <div x-ref="row" class="-mx-4 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-4 sm:mx-0 sm:px-0 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    @foreach ($list as $product)
                        <div class="w-[60%] shrink-0 snap-start sm:w-[34%] md:w-[26%] lg:w-[19%]">
                            @include('partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
                <button type="button" @click="scroll(-1)" aria-label="Sebelumnya" class="absolute left-0 top-1/3 hidden h-10 w-10 -translate-x-1/2 items-center justify-center rounded-full bg-black text-white shadow md:flex">&larr;</button>
                <button type="button" @click="scroll(1)" aria-label="Berikutnya" class="absolute right-0 top-1/3 hidden h-10 w-10 translate-x-1/2 items-center justify-center rounded-full bg-black text-white shadow md:flex">&rarr;</button>
            @endif
        </div>
    @endforeach
</section>

{{-- Kartu: Special Products, Latest News, Kupon --}}
<section class="container-page grid gap-6 py-12 md:grid-cols-2 lg:grid-cols-3">
    @foreach ([
        ['Special Products', 'Temukan penawaran eksklusif dan produk edisi terbatas, tersedia dalam waktu terbatas.', 'Jelajahi Sekarang', route('shop.special')],
        ['Latest News', 'Ikuti kabar terbaru seputar fashion dan olahraga. Baca artikel eksklusif kami.', 'Baca Selengkapnya', route('posts.index')],
        ['Kupon & Diskon', 'Belanja dengan tenang! Gunakan kode kupon dan dapatkan diskon untuk pembelian Anda.', 'Pakai Sekarang', route('cart.index')],
    ] as [$judul, $teks, $tombol, $url])
        <div class="flex flex-col bg-white p-6 shadow-lg">
            <h3 class="mb-4 text-2xl font-bold">{{ $judul }}</h3>
            <img src="{{ asset('assets/card1.jpg') }}" alt="{{ $judul }}" loading="lazy" class="mb-4 h-52 w-full object-cover">
            <p class="mb-5 flex-1 text-neutral-600">{{ $teks }}</p>
            <a href="{{ $url }}" class="btn self-start">{{ $tombol }}</a>
        </div>
    @endforeach
</section>

{{-- Testimoni --}}
<section class="bg-neutral-50 py-14">
    <div class="container-page">
        <h2 class="mb-2 text-center text-3xl font-bold">Kata Mereka</h2>
        <p class="mb-8 text-center text-neutral-600">Testimoni dari pelanggan Aeru Studio</p>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($testimonials as $t)
                <figure class="flex flex-col bg-white p-6 shadow">
                    <div class="mb-3 text-xl tracking-widest" aria-label="Rating {{ $t->rating }} dari 5">
                        {{ str_repeat('★', $t->rating) }}<span class="text-neutral-300">{{ str_repeat('★', 5 - $t->rating) }}</span>
                    </div>
                    <blockquote class="flex-1 text-neutral-700">“{{ $t->body }}”</blockquote>
                    <figcaption class="mt-4 font-bold">{{ $t->name }}@if ($t->city) <span class="font-normal text-neutral-500">· {{ $t->city }}</span>@endif</figcaption>
                </figure>
            @empty
                <p class="col-span-full text-center text-neutral-500">Belum ada testimoni.</p>
            @endforelse
        </div>

        <div class="mx-auto mt-10 max-w-xl bg-white p-6 shadow">
            <h3 class="mb-3 text-xl font-bold">Tulis Testimoni</h3>
            @auth
                <form method="POST" action="{{ route('account.testimonial') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="label" for="rating">Rating</label>
                        <select id="rating" name="rating" class="input">
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected(old('rating', 5) == $i)>{{ str_repeat('★', $i) }} ({{ $i }})</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="label" for="city">Kota (opsional)</label>
                        <input id="city" name="city" value="{{ old('city') }}" class="input">
                    </div>
                    <div>
                        <label class="label" for="body">Pengalaman Anda</label>
                        <textarea id="body" name="body" rows="3" class="input" required>{{ old('body') }}</textarea>
                        @error('body') <p class="err">{{ $message }}</p> @enderror
                    </div>
                    <button class="btn w-full">Kirim Testimoni</button>
                </form>
            @else
                <p class="text-neutral-600">Silakan <a href="{{ route('login') }}" class="font-bold underline">masuk</a> atau <a href="{{ route('register') }}" class="font-bold underline">daftar</a> untuk menulis testimoni.</p>
            @endauth
        </div>
    </div>
</section>
@endsection
