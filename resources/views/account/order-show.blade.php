@extends('layouts.app')
@section('title', 'Pesanan ' . $order->code)

@section('content')
<div class="container-page max-w-2xl py-8 sm:py-12">
    <a href="{{ route('account.orders') }}" class="text-sm underline">&larr; Semua pesanan</a>
    <h1 class="mb-1 mt-4 text-3xl font-bold">{{ $order->code }}</h1>
    <p class="mb-6 text-neutral-600">{{ $order->created_at->translatedFormat('d F Y, H:i') }} · Status: <strong class="text-black">{{ $order->status_label }}</strong></p>

    <div class="space-y-4 border p-5">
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
                <div class="flex justify-between"><dt>Diskon ({{ $order->coupon_code }})</dt><dd>-{{ rupiah($order->discount) }}</dd></div>
            @endif
            <div class="flex justify-between text-lg font-bold"><dt>Total</dt><dd>{{ rupiah($order->total) }}</dd></div>
        </dl>
        <p class="border-t pt-3 text-sm text-neutral-700">{{ $order->name }} · {{ $order->phone }}<br>{{ $order->address }}, {{ $order->city }} {{ $order->postal_code }}</p>
    </div>

    @if (in_array($order->status, ['baru', 'menunggu_pembayaran'], true))
        <a href="{{ $order->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="btn-wa mt-6 w-full sm:w-auto">LANJUTKAN PEMBAYARAN VIA WHATSAPP</a>
    @endif
</div>
@endsection
