<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function orders()
    {
        return view('account.orders', [
            'orders' => auth()->user()->orders()->latest()->paginate(10),
        ]);
    }

    public function orderShow(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        return view('account.order-show', ['order' => $order->load('items')]);
    }

    public function storeTestimonial(Request $request)
    {
        $data = $request->validate([
            'city'   => ['nullable', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'body'   => ['required', 'string', 'min:10', 'max:600'],
        ], ['body.min' => 'Testimoni minimal 10 karakter.']);

        Testimonial::create($data + [
            'user_id'      => auth()->id(),
            'name'         => auth()->user()->name,
            'is_published' => false,
        ]);

        return back()->with('success', 'Terima kasih! Testimoni Anda akan tampil setelah disetujui admin.');
    }
}
