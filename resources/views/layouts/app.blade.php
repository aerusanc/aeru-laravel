<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aeru Studio') — Aeru Studio</title>
    <meta name="description" content="@yield('description', 'Aeru Studio — toko online fashion dan sportswear. Belanja koleksi terbaru dan selesaikan pesanan lewat WhatsApp.')">
    <meta name="theme-color" content="#000000">
    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script>
        // Pencarian langsung pada panel search (dipakai oleh header)
        function searchBox() {
            return {
                q: '', results: [], recent: [], highlights: [], loaded: false, timer: null,
                async fetchData(q) {
                    try {
                        const r = await fetch('{{ route('search.suggest') }}?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } });
                        return await r.json();
                    } catch (e) { return { results: [], recent: [], highlights: [] }; }
                },
                async init() {
                    this.$watch('q', value => {
                        clearTimeout(this.timer);
                        this.timer = setTimeout(async () => {
                            this.results = value.trim().length >= 2 ? (await this.fetchData(value.trim())).results : [];
                        }, 250);
                    });
                },
                async load() {
                    if (this.loaded) return;
                    const d = await this.fetchData('');
                    this.recent = d.recent || []; this.highlights = d.highlights || []; this.loaded = true;
                },
            };
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    @stack('head')
</head>
<body class="flex min-h-screen flex-col pt-16 font-sans">
    @include('partials.header')

    @if (session('success') || session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
             class="{{ session('error') ? 'bg-red-600' : 'bg-neutral-900' }} text-white">
            <div class="container-page flex items-start justify-between gap-4 py-3 text-base">
                <p>{{ session('error') ?? session('success') }}</p>
                <button type="button" @click="show = false" class="shrink-0 font-bold" aria-label="Tutup">&times;</button>
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Tombol WhatsApp melayang --}}
    <a href="https://wa.me/{{ wa_number(config('shop.whatsapp')) }}?text={{ rawurlencode('Halo Aeru Studio, saya ingin bertanya tentang produk.') }}"
       target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp"
       class="fixed bottom-4 right-4 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg transition hover:scale-105 sm:bottom-6 sm:right-6">
        <svg viewBox="0 0 24 24" class="h-8 w-8" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
    </a>
</body>
</html>
