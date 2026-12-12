@extends('admin.layout')
@section('title', $order->code)

@section('content')
<a href="{{ route('admin.orders.index') }}" class="text-sm underline">&larr; Semua pesanan</a>
<div class="mb-6 mt-3 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-3xl font-bold">{{ $order->code }}</h1>
    <a href="https://wa.me/{{ wa_number($order->phone) }}?text={{ rawurlencode('Halo ' . $order->name . ', terima kasih sudah memesan di Aeru Studio. Pesanan ' . $order->code . ' dengan total ' . rupiah($order->total) . ' (belum termasuk ongkir). ') }}"
       target="_blank" rel="noopener noreferrer" class="btn-wa">Chat Pelanggan</a>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    <section class="space-y-4 bg-white p-5 shadow lg:col-span-2">
        <h2 class="text-xl font-bold">Item</h2>
        <ul class="divide-y">
            @foreach ($order->items as $i)
                <li class="flex justify-between gap-3 py-2"><span>{{ $i->product_name }} @if ($i->size)(Ukuran {{ $i->size }})@endif × {{ $i->qty }}</span><span>{{ rupiah($i->subtotal) }}</span></li>
            @endforeach
        </ul>
        <dl class="space-y-1 border-t pt-3">
            <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ rupiah($order->subtotal) }}</dd></div>
            @if ($order->discount > 0)<div class="flex justify-between"><dt>Diskon ({{ $order->coupon_code }})</dt><dd>-{{ rupiah($order->discount) }}</dd></div>@endif
            <div class="flex justify-between text-lg font-bold"><dt>Total (belum ongkir)</dt><dd>{{ rupiah($order->total) }}</dd></div>
        </dl>
    </section>
    <aside class="space-y-5">
        <section class="bg-white p-5 shadow">
            <h2 class="mb-3 text-xl font-bold">Status</h2>
            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="space-y-3">
                @csrf @method('PATCH')
                <select name="status" class="input">@foreach (config('shop.statuses') as $key => $label)<option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>@endforeach</select>
                <button class="btn w-full">Simpan Status</button>
            </form>
            <p class="mt-2 text-xs text-neutral-500">Status “Dibatalkan” otomatis mengembalikan stok.</p>
        </section>
        <section class="bg-white p-5 shadow">
            <h2 class="mb-3 text-xl font-bold">Pelanggan</h2>
            <p class="font-bold">{{ $order->name }}</p>
            <p>{{ $order->phone }}</p>
            @if ($order->email)<p>{{ $order->email }}</p>@endif
            <p class="mt-2">{{ $order->address }}, {{ $order->city }} {{ $order->postal_code }}</p>
            @if ($order->notes)<p class="mt-2 text-sm text-neutral-600">Catatan: {{ $order->notes }}</p>@endif
            <p class="mt-2 text-sm text-neutral-500">{{ $order->user ? 'Akun: ' . $order->user->email : 'Checkout sebagai tamu' }}</p>
        </section>
    </aside>
</div>
@endsection
