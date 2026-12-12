<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('cart', [
            'items'    => Cart::items(),
            'subtotal' => Cart::subtotal(),
            'discount' => Cart::discount(),
            'total'    => Cart::total(),
            'coupon'   => Cart::coupon(),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        $data  = $request->validate([
            'size' => ['required', 'string', 'max:10'],
            'qty'  => ['nullable', 'integer', 'min:1', 'max:20'],
        ], ['size.required' => 'Silakan pilih ukuran terlebih dahulu.']);

        $error = Cart::add($product, $data['size'], (int) ($data['qty'] ?? 1));
        if ($error) {
            return back()->withInput()->with('error', $error);
        }

        // Tombol "Beli Sekarang" langsung ke checkout
        if ($request->boolean('beli_sekarang')) {
            return redirect()->route('checkout.show');
        }

        return redirect()->route('cart.index')->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, string $key)
    {
        $qty   = (int) $request->input('qty', 1);
        $error = Cart::setQty($key, $qty);

        return back()->with($error ? 'error' : 'success', $error ?: 'Keranjang diperbarui.');
    }

    public function remove(string $key)
    {
        Cart::remove($key);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => ['required', 'string', 'max:50']], ['code.required' => 'Masukkan kode kupon.']);

        $coupon = Coupon::where('code', strtoupper(trim($request->input('code'))))->first();
        if (! $coupon) {
            return back()->with('error', 'Kode kupon tidak ditemukan.');
        }
        if ($problem = $coupon->problem(Cart::subtotal())) {
            return back()->with('error', $problem);
        }

        session(['cart_coupon' => $coupon->code]);

        return back()->with('success', "Kupon {$coupon->code} berhasil dipakai.");
    }

    public function removeCoupon()
    {
        session()->forget('cart_coupon');

        return back()->with('success', 'Kupon dihapus.');
    }
}
