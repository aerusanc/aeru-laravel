@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
<div class="container-page py-8 sm:py-12">
    <h1 class="mb-8 text-3xl font-bold">Keranjang Belanja</h1>

    @if ($items->isEmpty())
        <div class="mx-auto max-w-xl py-10 text-center">
            <h2 class="mb-4 text-2xl font-bold">Keranjang Anda Kosong</h2>
            <p>Butuh bantuan? Hubungi tim kami melalui WhatsApp:</p>
            <p class="font-bold">+{{ wa_number(config('shop.whatsapp')) }}</p>
            <p class="mb-6 text-sm text-neutral-600">{{ config('shop.hours') }}</p>
            <a href="{{ route('shop.index') }}" class="btn">LANJUT BELANJA</a>
        </div>
    @else
        <div class="grid gap-10 lg:grid-cols-[1fr_380px]">
            <div class="divide-y border-y">
                @foreach ($items as $item)
                    @php $p = $item['product']; @endphp
                    <div class="flex gap-4 py-5">
                        <a href="{{ route('product.show', $p) }}" class="shrink-0">
                            <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="h-28 w-20 object-cover sm:h-32 sm:w-24">
                        </a>
                        <div class="flex flex-1 flex-col">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <a href="{{ route('product.show', $p) }}" class="text-lg font-bold hover:underline">{{ $p->name }}</a>
                                    <p class="text-sm text-neutral-600">Ukuran: {{ $item['size'] }}</p>
                                    <p class="text-neutral-600">{{ rupiah($item['price']) }}</p>
                                </div>
                                <p class="font-bold">{{ rupiah($item['subtotal']) }}</p>
                            </div>
                            <div class="mt-auto flex items-center justify-between pt-3">
                                <form method="POST" action="{{ route('cart.update', $item['key']) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="{{ $p->stock }}" class="input !w-20 !py-1.5" aria-label="Jumlah">
                                    <button class="text-sm underline">Perbarui</button>
                                </form>
                                <form method="POST" action="{{ route('cart.remove', $item['key']) }}">
                                    @csrf @method('DELETE')
                                    <button class="text-sm text-red-600 underline">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="h-fit space-y-5 bg-neutral-50 p-6">
                <h2 class="text-xl font-bold">Ringkasan</h2>

                @if ($coupon)
                    <form method="POST" action="{{ route('cart.coupon.remove') }}" class="flex items-center justify-between bg-white p-3 text-sm">
                        @csrf @method('DELETE')
                        <span>Kupon <strong>{{ $coupon->code }}</strong> dipakai</span>
                        <button class="text-red-600 underline">Hapus</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('cart.coupon') }}" class="flex gap-2">
                        @csrf
                        <input name="code" placeholder="Kode kupon" class="input uppercase" value="{{ old('code') }}">
                        <button class="btn-outline !px-4">Pakai</button>
                    </form>
                @endif

                <dl class="space-y-2">
                    <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ rupiah($subtotal) }}</dd></div>
                    @if ($discount > 0)
                        <div class="flex justify-between text-green-700"><dt>Diskon</dt><dd>-{{ rupiah($discount) }}</dd></div>
                    @endif
                    <div class="flex justify-between text-sm text-neutral-500"><dt>Ongkos kirim</dt><dd>Dikonfirmasi via WhatsApp</dd></div>
                    <div class="flex justify-between border-t pt-3 text-xl font-bold"><dt>Total</dt><dd>{{ rupiah($total) }}</dd></div>
                </dl>

                <a href="{{ route('checkout.show') }}" class="btn w-full">LANJUT CHECKOUT</a>
                <a href="{{ route('shop.index') }}" class="block text-center text-sm underline">LANJUT BELANJA</a>
            </aside>
        </div>
    @endif
</div>
@endsection
