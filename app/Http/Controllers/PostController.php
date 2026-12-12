<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $tipe = array_key_exists($request->query('tipe'), Post::TYPES) ? $request->query('tipe') : null;

        $posts = Post::whereNotNull('published_at')->where('published_at', '<=', now())
            ->when($tipe, fn ($q) => $q->where('type', $tipe))
            ->latest('published_at')->paginate(9)->withQueryString();

        return view('posts.index', compact('posts', 'tipe'));
    }

    public function show(Post $post)
    {
        abort_unless($post->published_at && $post->published_at->isPast(), 404);

        return view('posts.show', compact('post'));
    }
}
