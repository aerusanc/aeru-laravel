@extends('admin.layout')
@section('title', 'Pesanan')

@section('content')
<h1 class="mb-6 text-3xl font-bold">Pesanan</h1>
<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input name="q" value="{{ $q }}" placeholder="Cari kode / nama / HP…" class="input max-w-xs">
    <select name="status" class="input !w-auto" onchange="this.form.submit()">
        <option value="">Semua status</option>
        @foreach (config('shop.statuses') as $key => $label)<option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>@endforeach
    </select>
    <button class="btn-outline">Cari</button>
</form>

<div class="overflow-x-auto bg-white shadow">
    <table class="w-full min-w-[640px] text-left">
        <thead class="border-b bg-neutral-50 text-sm"><tr><th class="p-3">Kode</th><th class="p-3">Pelanggan</th><th class="p-3">Total</th><th class="p-3">Status</th><th class="p-3">Tanggal</th></tr></thead>
        <tbody>
        @forelse ($orders as $o)
            <tr class="border-b hover:bg-neutral-50">
                <td class="p-3"><a href="{{ route('admin.orders.show', $o) }}" class="font-bold underline">{{ $o->code }}</a></td>
                <td class="p-3">{{ $o->name }}<br><span class="text-sm text-neutral-500">{{ $o->phone }}</span></td>
                <td class="p-3">{{ rupiah($o->total) }}<br><span class="text-sm text-neutral-500">{{ $o->items_count }} item</span></td>
                <td class="p-3">{{ $o->status_label }}</td>
                <td class="p-3 text-sm">{{ $o->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-6 text-center text-neutral-500">Tidak ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $orders->links() }}
@endsection
