<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function show()
    {
        if (Cart::items()->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        return view('checkout', [
            'items'    => Cart::items(),
            'subtotal' => Cart::subtotal(),
            'discount' => Cart::discount(),
            'total'    => Cart::total(),
            'coupon'   => Cart::coupon(),
            'user'     => auth()->user(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'phone'       => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'email'       => ['nullable', 'email', 'max:150'],
            'address'     => ['required', 'string', 'max:500'],
            'city'        => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'notes'       => ['nullable', 'string', 'max:500'],
        ], [
            'phone.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
        ]);

        $order = DB::transaction(function () use ($data) {
            $items = Cart::items();
            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['name' => 'Keranjang Anda kosong.']);
            }

            // Kunci baris produk agar stok aman dari pembelian bersamaan
            $products = Product::whereIn('id', $items->pluck('product.id'))->lockForUpdate()->get()->keyBy('id');
            $terjual  = [];
            foreach ($items as $item) {
                $terjual[$item['product']->id] = ($terjual[$item['product']->id] ?? 0) + $item['qty'];
            }
            foreach ($terjual as $id => $qty) {
                $p = $products[$id];
                if (! $p->is_active || $p->stock < $qty) {
                    throw ValidationException::withMessages([
                        'name' => "Stok {$p->name} tidak mencukupi. Silakan periksa kembali keranjang Anda.",
                    ]);
                }
            }

            $subtotal = $items->sum(fn ($i) => $products[$i['product']->id]->price * $i['qty']);
            $coupon   = Cart::coupon();
            $discount = $coupon ? $coupon->discountFor($subtotal) : 0;

            $order = Order::create([
                'code'        => Order::generateCode(),
                'user_id'     => auth()->id(),
                'name'        => $data['name'],
                'phone'       => $data['phone'],
                'email'       => $data['email'] ?? null,
                'address'     => $data['address'],
                'city'        => $data['city'],
                'postal_code' => $data['postal_code'] ?? null,
                'notes'       => $data['notes'] ?? null,
                'subtotal'    => $subtotal,
                'discount'    => $discount,
                'coupon_code' => $coupon?->code,
                'total'       => max($subtotal - $discount, 0),
                'status'      => 'menunggu_pembayaran',
            ]);

            foreach ($items as $item) {
                $p = $products[$item['product']->id];
                $order->items()->create([
                    'product_id'   => $p->id,
                    'product_name' => $p->name,
                    'size'         => $item['size'],
                    'price'        => $p->price,
                    'qty'          => $item['qty'],
                    'subtotal'     => $p->price * $item['qty'],
                ]);
            }

            foreach ($terjual as $id => $qty) {
                $products[$id]->decrement('stock', $qty);
            }
            if ($coupon) {
                Coupon::whereKey($coupon->id)->increment('used');
            }

            return $order;
        });

        Cart::clear();

        // Izinkan tamu melihat pesanannya sendiri pada sesi ini
        session()->push('my_orders', $order->code);
        session()->flash('just_ordered', true);

        return redirect()->route('checkout.done', $order);
    }

    public function done(Order $order)
    {
        $boleh = in_array($order->code, session('my_orders', []), true)
            || (auth()->check() && (auth()->id() === $order->user_id || auth()->user()->is_admin));
        abort_unless($boleh, 403);

        return view('checkout-done', [
            'order'      => $order->load('items'),
            'justOrdered' => session('just_ordered', false),
        ]);
    }
}
