<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $produk = fn (string $badge) => Product::active()->where('badge', $badge)->latest('id')->take(10)->get();

        return view('home', [
            'newProducts'  => $produk('New'),
            'bestSellers'  => $produk('Best Seller'),
            'testimonials' => Testimonial::where('is_published', true)->latest()->take(6)->get(),
            'posts'        => Post::whereNotNull('published_at')->where('published_at', '<=', now())->latest('published_at')->take(3)->get(),
        ]);
    }
}
