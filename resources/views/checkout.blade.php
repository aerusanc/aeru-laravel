@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="container-page py-8 sm:py-12">
    <h1 class="mb-8 text-3xl font-bold">Checkout</h1>

    <div class="grid gap-10 lg:grid-cols-[1fr_380px]">
        <form method="POST" action="{{ route('checkout.store') }}" class="space-y-5">
            @csrf
            <h2 class="text-xl font-bold">Data Pengiriman</h2>
            @if (! $user)
                <p class="bg-neutral-50 p-3 text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="font-bold underline">Masuk</a> agar data terisi otomatis dan pesanan tersimpan di akun Anda.</p>
            @endif

            <div>
                <label class="label" for="name">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name', $user?->name) }}" class="input" required autocomplete="name">
                @error('name') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="phone">Nomor WhatsApp</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', $user?->phone) }}" placeholder="081234567890" class="input" required autocomplete="tel">
                    @error('phone') <p class="err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="email">Email (opsional)</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user?->email) }}" class="input" autocomplete="email">
                    @error('email') <p class="err">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="label" for="address">Alamat lengkap</label>
                <textarea id="address" name="address" rows="3" class="input" required autocomplete="street-address">{{ old('address') }}</textarea>
                @error('address') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="city">Kota / Kabupaten</label>
                    <input id="city" name="city" value="{{ old('city') }}" class="input" required autocomplete="address-level2">
                    @error('city') <p class="err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="postal_code">Kode pos</label>
                    <input id="postal_code" name="postal_code" inputmode="numeric" value="{{ old('postal_code') }}" class="input" autocomplete="postal-code">
                    @error('postal_code') <p class="err">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="label" for="notes">Catatan (opsional)</label>
                <textarea id="notes" name="notes" rows="2" class="input">{{ old('notes') }}</textarea>
            </div>

            <div class="bg-neutral-50 p-4 text-sm text-neutral-700">
                Setelah menekan tombol di bawah, pesanan Anda tersimpan dan Anda akan diarahkan ke <strong>WhatsApp</strong> admin untuk konfirmasi ongkos kirim dan pembayaran.
            </div>
            <button class="btn-wa w-full">BUAT PESANAN &amp; LANJUT KE WHATSAPP</button>
        </form>

        <aside class="h-fit space-y-4 bg-neutral-50 p-6">
            <h2 class="text-xl font-bold">Pesanan Anda</h2>
            <ul class="divide-y">
                @foreach ($items as $item)
                    <li class="flex items-center gap-3 py-3">
                        <img src="{{ $item['product']->image_url }}" alt="" class="h-16 w-12 object-cover">
                        <div class="flex-1 text-sm">
                            <p class="font-bold">{{ $item['product']->name }}</p>
                            <p class="text-neutral-600">Ukuran {{ $item['size'] }} × {{ $item['qty'] }}</p>
                        </div>
                        <p class="text-sm">{{ rupiah($item['subtotal']) }}</p>
                    </li>
                @endforeach
            </ul>
            <dl class="space-y-2">
                <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ rupiah($subtotal) }}</dd></div>
                @if ($discount > 0)
                    <div class="flex justify-between text-green-700"><dt>Diskon ({{ $coupon->code }})</dt><dd>-{{ rupiah($discount) }}</dd></div>
                @endif
                <div class="flex justify-between text-sm text-neutral-500"><dt>Ongkos kirim</dt><dd>Via WhatsApp</dd></div>
                <div class="flex justify-between border-t pt-3 text-xl font-bold"><dt>Total</dt><dd>{{ rupiah($total) }}</dd></div>
            </dl>
            <a href="{{ route('cart.index') }}" class="block text-center text-sm underline">Ubah keranjang</a>
        </aside>
    </div>
</div>
@endsection
