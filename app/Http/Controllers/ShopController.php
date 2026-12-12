<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        return view('shop.index', [
            'title'    => 'Semua Produk',
            'subtitle' => 'Jelajahi koleksi lengkap pakaian dan aksesori eksklusif kami.',
            'products' => $this->listing(Product::active(), $request),
        ]);
    }

    public function special(Request $request)
    {
        return view('shop.index', [
            'title'    => 'Special Products',
            'subtitle' => 'Penawaran eksklusif dan produk edisi terbatas, tersedia dalam waktu terbatas.',
            'products' => $this->listing(Product::active()->where('is_special', true), $request),
        ]);
    }

    public function category(Request $request, Category $category)
    {
        return view('shop.index', [
            'title'    => $category->name,
            'subtitle' => $category->description ?: "Jelajahi koleksi {$category->name} kami.",
            'products' => $this->listing(Product::active()->where('category_id', $category->id), $request),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        // Simpan riwayat "terakhir dilihat" (maksimal 6)
        $recent = collect(session('recent', []))->reject(fn ($id) => $id === $product->id)->prepend($product->id)->take(6)->values()->all();
        session(['recent' => $recent]);

        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->inRandomOrder()->take(4)->get();

        return view('shop.show', compact('product', 'related'));
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $products = Product::active()
            ->when($q !== '', fn (Builder $query) => $query->where(function (Builder $w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('type', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%");
            }), fn (Builder $query) => $query->whereRaw('1 = 0'))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('shop.search', compact('products', 'q'));
    }

    /** JSON untuk panel pencarian (saran langsung, highlights, terakhir dilihat). */
    public function suggest(Request $request)
    {
        $q   = trim((string) $request->query('q', ''));
        $map = fn (Product $p) => [
            'name'  => $p->name,
            'url'   => route('product.show', $p),
            'price' => rupiah($p->price),
            'image' => $p->image_url,
        ];

        if (mb_strlen($q) >= 2) {
            return response()->json([
                'results' => Product::active()->where('name', 'like', "%{$q}%")->orderBy('name')->take(6)->get()->map($map),
            ]);
        }

        $ids    = session('recent', []);
        $recent = $ids
            ? Product::active()->whereIn('id', $ids)->get()->sortBy(fn ($p) => array_search($p->id, $ids))->values()->map($map)
            : [];

        return response()->json([
            'results'    => [],
            'recent'     => $recent,
            'highlights' => Product::active()->where('badge', 'Best Seller')->orderBy('name')->take(5)->pluck('name')->unique()->values(),
        ]);
    }

    protected function listing(Builder $query, Request $request)
    {
        if (in_array($request->query('jenis'), ['Sports', 'Fashion'], true)) {
            $query->where('type', $request->query('jenis'));
        }

        match ($request->query('urut')) {
            'termurah' => $query->orderBy('price'),
            'termahal' => $query->orderByDesc('price'),
            default    => $query->latest('id'),
        };

        return $query->paginate(12)->withQueryString();
    }
}
