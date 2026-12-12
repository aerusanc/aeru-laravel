@extends('admin.layout')
@section('title', 'Produk')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-3xl font-bold">Produk</h1>
    <a href="{{ route('admin.products.create') }}" class="btn">+ Tambah Produk</a>
</div>
<form method="GET" class="mb-4 flex gap-2"><input name="q" value="{{ $q }}" placeholder="Cari produk…" class="input max-w-sm"><button class="btn-outline">Cari</button></form>

<div class="overflow-x-auto bg-white shadow">
    <table class="w-full min-w-[640px] text-left">
        <thead class="border-b bg-neutral-50 text-sm"><tr><th class="p-3">Produk</th><th class="p-3">Kategori</th><th class="p-3">Harga</th><th class="p-3">Stok</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead>
        <tbody>
        @forelse ($products as $p)
            <tr class="border-b">
                <td class="p-3"><div class="flex items-center gap-3"><img src="{{ $p->image_url }}" alt="" class="h-14 w-10 object-cover"><div><p class="font-bold">{{ $p->name }}</p><p class="text-xs text-neutral-500">{{ $p->badge }} · {{ $p->type }}</p></div></div></td>
                <td class="p-3">{{ $p->category?->name ?? '-' }}</td>
                <td class="p-3">{{ rupiah($p->price) }}</td>
                <td class="p-3 {{ $p->stock <= 3 ? 'font-bold text-red-600' : '' }}">{{ $p->stock }}</td>
                <td class="p-3 text-sm">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}@if ($p->is_special) · Special @endif</td>
                <td class="whitespace-nowrap p-3 text-right">
                    <a href="{{ route('admin.products.edit', $p) }}" class="underline">Edit</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="ml-3 inline" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="text-red-600 underline">Hapus</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="p-6 text-center text-neutral-500">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $products->links() }}
@endsection
