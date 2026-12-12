<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q      = trim((string) $request->query('q'));

        return view('admin.orders.index', [
            'orders' => Order::withCount('items')
                ->when(array_key_exists((string) $status, config('shop.statuses')), fn ($query) => $query->where('status', $status))
                ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('code', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")))
                ->latest()->paginate(15)->withQueryString(),
            'status' => $status,
            'q'      => $q,
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('items', 'user')]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(config('shop.statuses')))],
        ]);

        DB::transaction(function () use ($order, $data) {
            // Jika pesanan dibatalkan, kembalikan stok. Jika diaktifkan lagi, kurangi stok.
            if ($data['status'] === 'dibatalkan' && $order->status !== 'dibatalkan') {
                foreach ($order->items as $item) {
                    $item->product?->increment('stock', $item->qty);
                }
            } elseif ($order->status === 'dibatalkan' && $data['status'] !== 'dibatalkan') {
                foreach ($order->items as $item) {
                    $item->product?->decrement('stock', min($item->qty, $item->product->stock));
                }
            }
            $order->update(['status' => $data['status']]);
        });

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
