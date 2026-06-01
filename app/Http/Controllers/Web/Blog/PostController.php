<?php

namespace App\Http\Controllers\Web\Blog;

use App\Http\Controllers\Controller;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::published()->with('author')
            ->latest('published_at')
            ->paginate(9);

        return view('web.blog.index', compact('posts'));
    }

    public function show($slug)
    {
        $post = Post::published()->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $recent = Post::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('web.blog.show', compact('post', 'recent'));
    }
}
