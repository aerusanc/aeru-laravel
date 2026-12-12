@extends('admin.layout')
@section('title', 'Testimoni')

@section('content')
<h1 class="mb-6 text-3xl font-bold">Testimoni</h1>
<div class="space-y-3">
    @forelse ($testimonials as $t)
        <div class="flex flex-col gap-3 bg-white p-5 shadow sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="font-bold">{{ $t->name }} @if ($t->city)<span class="font-normal text-neutral-500">· {{ $t->city }}</span>@endif <span class="ml-2">{{ str_repeat('★', $t->rating) }}</span></p>
                <p class="mt-1 text-neutral-700">{{ $t->body }}</p>
                <p class="mt-1 text-sm {{ $t->is_published ? 'text-green-700' : 'text-amber-600' }}">{{ $t->is_published ? 'Ditampilkan' : 'Menunggu persetujuan' }}</p>
            </div>
            <div class="flex shrink-0 gap-3">
                <form method="POST" action="{{ route('admin.testimonials.toggle', $t) }}">@csrf @method('PATCH')<button class="btn-outline !py-2">{{ $t->is_published ? 'Sembunyikan' : 'Setujui' }}</button></form>
                <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" onsubmit="return confirm('Hapus testimoni ini?')">@csrf @method('DELETE')<button class="px-3 py-2 text-red-600 underline">Hapus</button></form>
            </div>
        </div>
    @empty
        <p class="text-neutral-500">Belum ada testimoni.</p>
    @endforelse
</div>
{{ $testimonials->links() }}
@endsection
