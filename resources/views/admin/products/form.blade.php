@extends('admin.layout')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<h1 class="mb-6 text-3xl font-bold">{{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}</h1>

<form method="POST" enctype="multipart/form-data" class="grid gap-5 bg-white p-6 shadow md:grid-cols-2"
      action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if ($product->exists) @method('PUT') @endif

    <div class="md:col-span-2">
        <label class="label" for="name">Nama produk</label>
        <input id="name" name="name" value="{{ old('name', $product->name) }}" class="input" required>
        @error('name') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="label" for="category_id">Kategori</label>
        <select id="category_id" name="category_id" class="input">
            <option value="">— Tanpa kategori —</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="label" for="type">Jenis</label>
            <select id="type" name="type" class="input">@foreach (['Sports', 'Fashion'] as $t)<option @selected(old('type', $product->type) === $t)>{{ $t }}</option>@endforeach</select>
        </div>
        <div>
            <label class="label" for="badge">Label</label>
            <select id="badge" name="badge" class="input">@foreach (['New', 'Best Seller'] as $b)<option @selected(old('badge', $product->badge) === $b)>{{ $b }}</option>@endforeach</select>
        </div>
    </div>
    <div>
        <label class="label" for="price">Harga (Rp)</label>
        <input id="price" type="number" min="0" name="price" value="{{ old('price', $product->price) }}" class="input" required>
        @error('price') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="label" for="stock">Stok</label>
        <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" class="input" required>
        @error('stock') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="label" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="input">{{ old('description', $product->description) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="label" for="details">Detail produk (satu poin per baris)</label>
        <textarea id="details" name="details" rows="5" class="input">{{ old('details', implode("\n", $product->details ?? [])) }}</textarea>
    </div>
    <div>
        <label class="label" for="sizes">Ukuran (pisahkan koma; kosong = XS–XXL)</label>
        <input id="sizes" name="sizes" value="{{ old('sizes', implode(', ', $product->sizes ?? [])) }}" placeholder="S, M, L, XL" class="input">
    </div>
    <div>
        <label class="label" for="color">Warna</label>
        <input id="color" name="color" value="{{ old('color', $product->color) }}" class="input">
    </div>
    <div>
        <label class="label" for="product_code">Kode produk</label>
        <input id="product_code" name="product_code" value="{{ old('product_code', $product->product_code) }}" class="input">
    </div>
    <div>
        <label class="label" for="material">Bahan</label>
        <input id="material" name="material" value="{{ old('material', $product->material) }}" class="input">
    </div>
    <div class="md:col-span-2">
        <label class="label" for="image">Foto produk (JPG/PNG/WEBP, maks 3 MB)</label>
        @if ($product->exists)<img src="{{ $product->image_url }}" alt="" class="mb-2 h-28 w-20 object-cover">@endif
        <input id="image" type="file" name="image" accept="image/*" class="input">
        @error('image') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="flex flex-wrap gap-6 md:col-span-2">
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-black" @checked(old('is_active', $product->is_active))> Tampilkan di toko</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_special" value="1" class="h-4 w-4 accent-black" @checked(old('is_special', $product->is_special))> Special Product</label>
    </div>
    <div class="flex gap-3 md:col-span-2">
        <button class="btn">Simpan</button>
        <a href="{{ route('admin.products.index') }}" class="btn-outline">Batal</a>
    </div>
</form>
@endsection
