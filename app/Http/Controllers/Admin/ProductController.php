<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        return view('admin.products.index', [
            'products' => Product::with('category')
                ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
                ->latest('id')->paginate(15)->withQueryString(),
            'q' => $q,
        ]);
    }

    public function create()
    {
        return view('admin.products.form', [
            'product'    => new Product(['type' => 'Fashion', 'badge' => 'New', 'stock' => 10, 'is_active' => true]),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', [
            'product'    => $product,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);
        if ($product->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }
        if ($request->hasFile('image')) {
            $this->deleteImage($product);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->deleteImage($product);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk dihapus.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:150'],
            'category_id'  => ['nullable', 'exists:categories,id'],
            'type'         => ['required', 'in:Sports,Fashion'],
            'badge'        => ['required', 'in:New,Best Seller'],
            'price'        => ['required', 'integer', 'min:0'],
            'stock'        => ['required', 'integer', 'min:0'],
            'description'  => ['nullable', 'string', 'max:2000'],
            'details'      => ['nullable', 'string', 'max:3000'],
            'sizes'        => ['nullable', 'string', 'max:100'],
            'color'        => ['nullable', 'string', 'max:100'],
            'product_code' => ['nullable', 'string', 'max:100'],
            'material'     => ['nullable', 'string', 'max:150'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $data['name']       = trim($data['name']);
        $data['details']    = collect(preg_split('/\r\n|\r|\n/', (string) ($data['details'] ?? '')))
            ->map(fn ($l) => trim($l))->filter()->values()->all();
        $data['sizes']      = collect(explode(',', (string) ($data['sizes'] ?? '')))
            ->map(fn ($s) => strtoupper(trim($s)))->filter()->values()->all() ?: null;
        $data['is_special'] = $request->boolean('is_special');
        $data['is_active']  = $request->boolean('is_active');
        unset($data['image']);

        return $data;
    }

    protected function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $i    = 2;
        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    protected function deleteImage(Product $product): void
    {
        if ($product->image && str_starts_with($product->image, 'products/')) {
            Storage::disk('public')->delete($product->image);
        }
    }
}
