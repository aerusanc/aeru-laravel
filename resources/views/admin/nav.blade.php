<a href="{{ route('admin.dashboard') }}" class="hover:text-neutral-300">Dashboard</a>
<a href="{{ route('admin.orders.index') }}" class="hover:text-neutral-300">Pesanan</a>
<a href="{{ route('admin.products.index') }}" class="hover:text-neutral-300">Produk</a>
<a href="{{ route('admin.testimonials.index') }}" class="hover:text-neutral-300">Testimoni</a>
<a href="{{ route('home') }}" target="_blank" class="text-neutral-400 hover:text-white">Lihat Toko ↗</a>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="text-neutral-400 hover:text-white">Keluar</button></form>
