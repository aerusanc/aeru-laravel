<footer class="mt-16 bg-black text-white">
    <div class="container-page grid gap-8 py-10 text-center sm:grid-cols-3 sm:text-left">
        <div>
            <img src="{{ asset('assets/white.png') }}" alt="Aeru Studio" class="mx-auto h-8 w-auto sm:mx-0">
            <p class="mt-3 text-neutral-400">Fashion dan sportswear dengan sentuhan eksklusif.</p>
        </div>
        <div>
            <h3 class="mb-3 font-bold tracking-wide">BELANJA</h3>
            <ul class="space-y-1 text-neutral-300">
                <li><a href="{{ route('shop.category', 'mens') }}" class="hover:text-white hover:underline">Pria</a></li>
                <li><a href="{{ route('shop.category', 'womens') }}" class="hover:text-white hover:underline">Wanita</a></li>
                <li><a href="{{ route('shop.category', 'accessories') }}" class="hover:text-white hover:underline">Aksesori</a></li>
                <li><a href="{{ route('posts.index') }}" class="hover:text-white hover:underline">Berita &amp; Promosi</a></li>
            </ul>
        </div>
        <div>
            <h3 class="mb-3 font-bold tracking-wide">HUBUNGI KAMI</h3>
            <ul class="space-y-1 text-neutral-300">
                <li><a href="https://wa.me/{{ wa_number(config('shop.whatsapp')) }}" target="_blank" rel="noopener noreferrer" class="hover:text-white hover:underline">WhatsApp: +{{ wa_number(config('shop.whatsapp')) }}</a></li>
                <li><a href="{{ config('shop.instagram') }}" target="_blank" rel="noopener noreferrer" class="hover:text-white hover:underline">Follow us on Instagram</a></li>
                <li class="text-sm text-neutral-500">{{ config('shop.hours') }}</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-neutral-800 py-4 text-center text-sm text-neutral-400">©2024 Aeru✧Studio.</div>
</footer>
