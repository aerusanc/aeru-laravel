@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<h1 class="mb-6 text-3xl font-bold">Dashboard</h1>

<div class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
    @foreach ([
        ['Total Pesanan', $orderCount], ['Perlu Diproses', $newOrders],
        ['Pendapatan (dibayar)', rupiah($revenue)], ['Testimoni Menunggu', $pendingReview],
    ] as [$label, $value])
        <div class="bg-white p-5 shadow">
            <p class="text-sm text-neutral-500">{{ $label }}</p>
            <p class="mt-1 text-2xl font-bold">{{ $value }}</p>
        </div>
    @endforeach
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <section class="bg-white p-5 shadow">
        <div class="mb-3 flex items-center justify-between"><h2 class="text-xl font-bold">Pesanan Terbaru</h2><a href="{{ route('admin.orders.index') }}" class="text-sm underline">Semua</a></div>
        @forelse ($latestOrders as $o)
            <a href="{{ route('admin.orders.show', $o) }}" class="flex justify-between gap-3 border-t py-2 hover:bg-neutral-50">
                <span>{{ $o->code }}<br><span class="text-sm text-neutral-500">{{ $o->name }}</span></span>
                <span class="text-right">{{ rupiah($o->total) }}<br><span class="text-sm text-neutral-500">{{ $o->status_label }}</span></span>
            </a>
        @empty
            <p class="text-neutral-500">Belum ada pesanan.</p>
        @endforelse
    </section>
    <section class="bg-white p-5 shadow">
        <h2 class="mb-3 text-xl font-bold">Stok Menipis (≤ 3)</h2>
        @forelse ($lowStock as $p)
            <a href="{{ route('admin.products.edit', $p) }}" class="flex justify-between border-t py-2 hover:bg-neutral-50"><span>{{ $p->name }}</span><span class="{{ $p->stock == 0 ? 'font-bold text-red-600' : '' }}">{{ $p->stock }} pcs</span></a>
        @empty
            <p class="text-neutral-500">Semua stok aman.</p>
        @endforelse
    </section>
</div>
@endsection
