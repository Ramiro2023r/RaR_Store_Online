<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class CatalogController extends Controller
{
    public function index($categoriaSlug = null)
    {
        $categories = Category::where('status', true)->withCount('products')->get();

        $query = Product::active()->with(['category', 'images']);

        if ($categoriaSlug) {
            $category = Category::where('slug', $categoriaSlug)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($search = request('buscar')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->latest()->paginate(12);

        $currentCategory = null;
        if ($categoriaSlug) {
            $currentCategory = Category::where('slug', $categoriaSlug)->first();
        }

        return view('web.catalog.index', compact('products', 'categories', 'currentCategory'));
    }

    public function show($slug)
    {
        $product = Product::active()->with(['category', 'images'])
            ->where('slug', $slug)
            ->firstOrFail();

        $product->increment('visits');

        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with('images')
            ->take(4)
            ->get();

        return view('web.catalog.show', compact('product', 'related'));
    }
}
