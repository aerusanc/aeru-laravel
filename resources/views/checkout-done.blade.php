@extends('layouts.app')
@section('title', 'Pesanan Berhasil')

@section('content')
<div class="container-page max-w-2xl py-10 sm:py-16"
     x-data="{ sisa: {{ $justOrdered ? 6 : 0 }}, timer: null,
               init() { if (this.sisa > 0) { this.timer = setInterval(() => { this.sisa--; if (this.sisa <= 0) { clearInterval(this.timer); window.location.href = {!! json_encode($order->whatsappUrl(), JSON_HEX_QUOT|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_TAG) !!}; } }, 1000); } },
               batal() { clearInterval(this.timer); this.sisa = 0; } }">
    <div class="mb-8 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-black text-3xl text-white">✓</div>
        <h1 class="text-3xl font-bold">Pesanan Berhasil Dibuat</h1>
        <p class="mt-2 text-neutral-600">No. pesanan: <strong class="text-black">{{ $order->code }}</strong></p>
    </div>

    <div class="mb-6 bg-neutral-50 p-5 text-center">
        <p class="mb-4">Satu langkah lagi! Kirim rincian pesanan ke WhatsApp admin untuk konfirmasi ongkos kirim dan pembayaran.</p>
        <a href="{{ $order->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="btn-wa w-full sm:w-auto">LANJUTKAN KE WHATSAPP</a>
        <p x-show="sisa > 0" x-cloak class="mt-3 text-sm text-neutral-600">
            Mengalihkan otomatis dalam <span x-text="sisa"></span> detik… <button type="button" @click="batal()" class="underline">Batalkan</button>
        </p>
    </div>

    <div class="space-y-4 border p-5">
        <h2 class="text-xl font-bold">Rincian Pesanan</h2>
        <ul class="divide-y">
            @foreach ($order->items as $item)
                <li class="flex justify-between gap-3 py-2">
                    <span>{{ $item->product_name }} @if ($item->size)(Ukuran {{ $item->size }})@endif × {{ $item->qty }}</span>
                    <span>{{ rupiah($item->subtotal) }}</span>
                </li>
            @endforeach
        </ul>
        <dl class="space-y-1 border-t pt-3">
            <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ rupiah($order->subtotal) }}</dd></div>
            @if ($order->discount > 0)
                <div class="flex justify-between text-green-700"><dt>Diskon ({{ $order->coupon_code }})</dt><dd>-{{ rupiah($order->discount) }}</dd></div>
            @endif
            <div class="flex justify-between text-lg font-bold"><dt>Total</dt><dd>{{ rupiah($order->total) }}</dd></div>
        </dl>
        <div class="border-t pt-3 text-sm text-neutral-700">
            <p class="font-bold">{{ $order->name }} · {{ $order->phone }}</p>
            <p>{{ $order->address }}, {{ $order->city }} {{ $order->postal_code }}</p>
        </div>
    </div>

    <div class="mt-8 text-center">
        <a href="{{ route('home') }}" class="underline">Kembali ke beranda</a>
    </div>
</div>
@endsection
