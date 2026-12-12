<header x-data="{ menu: false, searchOpen: false, user: false }"
        @keydown.escape.window="menu = false; searchOpen = false; user = false"
        class="fixed inset-x-0 top-0 z-50 bg-black text-white">
    <div class="container-page grid h-16 grid-cols-[1fr_auto_1fr] items-center">

        {{-- Kiri: tombol menu (HP) & navigasi (desktop) --}}
        <div class="flex items-center">
            <button type="button" class="-ml-2 p-2 md:hidden" @click="menu = !menu" :aria-expanded="menu" aria-label="Menu">
                <svg x-show="!menu" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="menu" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>

            <nav class="hidden items-center gap-8 md:flex">
                <div class="group relative">
                    <a href="{{ route('shop.index') }}" class="py-5 tracking-wide hover:text-neutral-300">SHOP</a>
                    <div class="invisible absolute left-0 top-full w-48 bg-white text-black opacity-0 shadow-lg transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                        <a href="{{ route('shop.index') }}" class="block px-4 py-2 hover:bg-neutral-100">Semua Produk</a>
                        <a href="{{ route('shop.category', 'mens') }}" class="block px-4 py-2 hover:bg-neutral-100">Pria</a>
                        <a href="{{ route('shop.category', 'womens') }}" class="block px-4 py-2 hover:bg-neutral-100">Wanita</a>
                        <a href="{{ route('shop.category', 'accessories') }}" class="block px-4 py-2 hover:bg-neutral-100">Aksesori</a>
                    </div>
                </div>
                <div class="group relative">
                    <a href="{{ route('posts.index') }}" class="py-5 tracking-wide hover:text-neutral-300">BERITA</a>
                    <div class="invisible absolute left-0 top-full w-48 bg-white text-black opacity-0 shadow-lg transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                        <a href="{{ route('posts.index', ['tipe' => 'news']) }}" class="block px-4 py-2 hover:bg-neutral-100">Berita Terbaru</a>
                        <a href="{{ route('posts.index', ['tipe' => 'event']) }}" class="block px-4 py-2 hover:bg-neutral-100">Acara Mendatang</a>
                        <a href="{{ route('posts.index', ['tipe' => 'promo']) }}" class="block px-4 py-2 hover:bg-neutral-100">Promosi</a>
                    </div>
                </div>
            </nav>
        </div>

        {{-- Tengah: logo --}}
        <a href="{{ route('home') }}" class="justify-self-center">
            <img src="{{ asset('assets/white.png') }}" alt="Aeru Studio" class="h-7 w-auto sm:h-8">
        </a>

        {{-- Kanan: cari, keranjang, akun --}}
        <div class="flex items-center justify-end gap-1 sm:gap-3">
            <button type="button" class="p-2 hover:text-neutral-300" aria-label="Cari produk"
                    @click="searchOpen = true; menu = false; $nextTick(() => { $refs.searchInput.focus(); })">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.300-4.300"/></svg>
            </button>

            <a href="{{ route('cart.index') }}" class="relative p-2 hover:text-neutral-300" aria-label="Keranjang">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 4h2l2.400 11.200a1 1 0 0 0 1 .8h8.800a1 1 0 0 0 1-.8L20 8H6"/><circle cx="9" cy="20" r="1.200"/><circle cx="17" cy="20" r="1.200"/></svg>
                @if ($cartCount > 0)
                    <span class="absolute right-0 top-0 flex h-5 min-w-5 items-center justify-center rounded-full bg-white px-1 text-xs font-bold text-black">{{ $cartCount }}</span>
                @endif
            </a>

            <div class="relative">
                <button type="button" class="p-2 hover:text-neutral-300" @click="user = !user; menu = false" aria-label="Akun">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                </button>
                <div x-show="user" x-cloak @click.outside="user = false" x-transition.opacity
                     class="absolute right-0 top-full mt-2 w-56 bg-white text-black shadow-lg">
                    @auth
                        <p class="border-b px-4 py-3 text-sm text-neutral-500">Halo, {{ Str::limit(auth()->user()->name, 22) }}</p>
                        @if (auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-neutral-100">Panel Admin</a>
                        @endif
                        <a href="{{ route('account.orders') }}" class="block px-4 py-2 hover:bg-neutral-100">Pesanan Saya</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="block w-full px-4 py-2 text-left hover:bg-neutral-100">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block px-4 py-2 hover:bg-neutral-100">Masuk</a>
                        <a href="{{ route('register') }}" class="block px-4 py-2 hover:bg-neutral-100">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- Menu HP --}}
    <nav x-show="menu" x-cloak x-transition class="max-h-[calc(100vh-4rem)] overflow-y-auto border-t border-neutral-800 bg-black md:hidden">
        <div class="container-page space-y-1 py-4" x-data="{ shop: false, news: false }">
            <button type="button" class="flex w-full items-center justify-between py-3 text-left tracking-wide" @click="shop = !shop">
                SHOP <span x-text="shop ? '−' : '+'"></span>
            </button>
            <div x-show="shop" x-cloak class="space-y-1 pb-2 pl-4 text-neutral-300">
                <a href="{{ route('shop.index') }}" class="block py-2">Semua Produk</a>
                <a href="{{ route('shop.category', 'mens') }}" class="block py-2">Pria</a>
                <a href="{{ route('shop.category', 'womens') }}" class="block py-2">Wanita</a>
                <a href="{{ route('shop.category', 'accessories') }}" class="block py-2">Aksesori</a>
            </div>
            <button type="button" class="flex w-full items-center justify-between py-3 text-left tracking-wide" @click="news = !news">
                BERITA <span x-text="news ? '−' : '+'"></span>
            </button>
            <div x-show="news" x-cloak class="space-y-1 pb-2 pl-4 text-neutral-300">
                <a href="{{ route('posts.index', ['tipe' => 'news']) }}" class="block py-2">Berita Terbaru</a>
                <a href="{{ route('posts.index', ['tipe' => 'event']) }}" class="block py-2">Acara Mendatang</a>
                <a href="{{ route('posts.index', ['tipe' => 'promo']) }}" class="block py-2">Promosi</a>
            </div>
            <a href="{{ route('cart.index') }}" class="block py-3 tracking-wide">KERANJANG @if ($cartCount > 0) ({{ $cartCount }}) @endif</a>
        </div>
    </nav>

    {{-- Panel pencarian --}}
    <div x-show="searchOpen" x-cloak x-transition.opacity x-data="searchBox()" x-effect="if (searchOpen) load()"
         class="fixed inset-0 top-16 z-50 overflow-y-auto bg-white text-black" @click.self="searchOpen = false">
        <div class="container-page max-w-3xl py-6 sm:py-10">
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-xl font-bold">Cari Produk</h2>
                <button type="button" class="p-2 text-2xl leading-none" @click="searchOpen = false" aria-label="Tutup pencarian">&times;</button>
            </div>

            <form action="{{ route('search') }}" method="GET" class="relative mb-6">
                <input type="search" name="q" x-ref="searchInput" x-model="q" autocomplete="off" placeholder="Ketik nama produk…"
                       class="w-full border-b-2 border-black py-3 pr-12 text-lg outline-none">
                <button class="absolute right-0 top-1/2 -translate-y-1/2 p-2" aria-label="Cari">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.300-4.300"/></svg>
                </button>
            </form>

            {{-- Hasil langsung --}}
            <template x-if="q.trim().length >= 2">
                <div>
                    <p x-show="results.length === 0" class="text-neutral-500">Tidak ada produk yang cocok. Tekan Enter untuk pencarian lengkap.</p>
                    <ul class="divide-y">
                        <template x-for="p in results" :key="p.url">
                            <li>
                                <a :href="p.url" class="flex items-center gap-4 py-3 hover:bg-neutral-50">
                                    <img :src="p.image" :alt="p.name" class="h-16 w-12 object-cover">
                                    <span class="flex-1 font-bold" x-text="p.name"></span>
                                    <span class="text-neutral-600" x-text="p.price"></span>
                                </a>
                            </li>
                        </template>
                    </ul>
                </div>
            </template>

            {{-- Highlights & terakhir dilihat --}}
            <template x-if="q.trim().length < 2">
                <div class="space-y-8">
                    <div x-show="highlights.length">
                        <h3 class="mb-3 text-sm font-bold tracking-wide">HIGHLIGHTS</h3>
                        <ul class="space-y-2">
                            <template x-for="h in highlights" :key="h">
                                <li><a :href="'{{ route('search') }}?q=' + encodeURIComponent(h)" class="hover:underline" x-text="h"></a></li>
                            </template>
                        </ul>
                    </div>
                    <div x-show="recent.length">
                        <h3 class="mb-3 text-sm font-bold tracking-wide">TERAKHIR DILIHAT</h3>
                        <div class="flex gap-4 overflow-x-auto pb-2">
                            <template x-for="p in recent" :key="p.url">
                                <a :href="p.url" class="w-28 shrink-0">
                                    <img :src="p.image" :alt="p.name" class="aspect-[3/4] w-full object-cover">
                                    <span class="mt-1 block truncate text-sm" x-text="p.name"></span>
                                </a>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</header>
