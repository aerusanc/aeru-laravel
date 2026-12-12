@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<div class="container-page max-w-3xl py-8 sm:py-12">
    <h1 class="mb-8 text-3xl font-bold">Pesanan Saya</h1>
    @forelse ($orders as $order)
        <a href="{{ route('account.orders.show', $order) }}" class="mb-3 flex items-center justify-between gap-4 border p-4 hover:bg-neutral-50">
            <div>
                <p class="font-bold">{{ $order->code }}</p>
                <p class="text-sm text-neutral-600">{{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
            </div>
            <div class="text-right">
                <p class="font-bold">{{ rupiah($order->total) }}</p>
                <p class="text-sm text-neutral-600">{{ $order->status_label }}</p>
            </div>
        </a>
    @empty
        <p class="py-10 text-center text-neutral-500">Anda belum memiliki pesanan. <a href="{{ route('shop.index') }}" class="underline">Mulai belanja</a></p>
    @endforelse
    {{ $orders->links() }}
</div>
@endsection
