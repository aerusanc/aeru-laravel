<?php

namespace App\Support;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Keranjang belanja berbasis session (bisa dipakai tamu maupun pengguna login).
 * Kunci item: "{id_produk}-{ukuran}", contoh "12-XL".
 */
class Cart
{
    protected static ?Collection $cache = null;

    public static function raw(): array
    {
        return session()->get('cart', []);
    }

    protected static function save(array $cart): void
    {
        session()->put('cart', $cart);
        static::$cache = null;
    }

    /** Jumlah total barang (tanpa query database). */
    public static function count(): int
    {
        return (int) collect(static::raw())->sum('qty');
    }

    /** Tambah produk. Mengembalikan pesan error, atau null jika berhasil. */
    public static function add(Product $product, string $size, int $qty = 1): ?string
    {
        if (! $product->is_active) {
            return 'Produk ini sedang tidak tersedia.';
        }
        if (! in_array($size, $product->available_sizes, true)) {
            return 'Silakan pilih ukuran terlebih dahulu.';
        }

        $cart   = static::raw();
        $key    = $product->id . '-' . $size;
        $newQty = ($cart[$key]['qty'] ?? 0) + max($qty, 1);

        if ($product->stock < 1) {
            return "Maaf, stok {$product->name} sedang habis.";
        }
        if ($newQty > $product->stock) {
            return "Stok {$product->name} tersisa {$product->stock} pcs.";
        }

        $cart[$key] = ['product_id' => $product->id, 'size' => $size, 'qty' => $newQty];
        static::save($cart);

        return null;
    }

    public static function setQty(string $key, int $qty): ?string
    {
        $cart = static::raw();
        if (! isset($cart[$key])) {
            return null;
        }
        if ($qty < 1) {
            return static::remove($key);
        }

        $product = Product::active()->find($cart[$key]['product_id']);
        if (! $product) {
            return static::remove($key);
        }
        if ($qty > $product->stock) {
            $cart[$key]['qty'] = $product->stock;
            static::save($cart);
            return "Stok {$product->name} tersisa {$product->stock} pcs.";
        }

        $cart[$key]['qty'] = $qty;
        static::save($cart);

        return null;
    }

    public static function remove(string $key): ?string
    {
        $cart = static::raw();
        unset($cart[$key]);
        static::save($cart);

        return null;
    }

    public static function clear(): void
    {
        session()->forget(['cart', 'cart_coupon']);
        static::$cache = null;
    }

    /** Daftar item lengkap dengan data produk terbaru dari database. */
    public static function items(): Collection
    {
        if (static::$cache !== null) {
            return static::$cache;
        }

        $cart = static::raw();
        if (! $cart) {
            return static::$cache = collect();
        }

        $products = Product::active()
            ->whereIn('id', collect($cart)->pluck('product_id')->unique())
            ->get()
            ->keyBy('id');

        return static::$cache = collect($cart)
            ->map(function (array $row, string $key) use ($products) {
                $product = $products->get($row['product_id']);
                if (! $product) {
                    return null;
                }
                $qty = min((int) $row['qty'], $product->stock);
                if ($qty < 1) {
                    return null;
                }

                return [
                    'key'      => $key,
                    'product'  => $product,
                    'size'     => $row['size'],
                    'qty'      => $qty,
                    'price'    => $product->price,
                    'subtotal' => $product->price * $qty,
                ];
            })
            ->filter();
    }

    public static function subtotal(): int
    {
        return (int) static::items()->sum('subtotal');
    }

    public static function coupon(): ?Coupon
    {
        $code = session('cart_coupon');
        if (! $code) {
            return null;
        }

        $coupon = Coupon::where('code', $code)->first();
        if (! $coupon || $coupon->problem(static::subtotal())) {
            return null;
        }

        return $coupon;
    }

    public static function discount(): int
    {
        $coupon = static::coupon();

        return $coupon ? $coupon->discountFor(static::subtotal()) : 0;
    }

    public static function total(): int
    {
        return max(static::subtotal() - static::discount(), 0);
    }
}
