<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('active', true)->get();
        $categories = Category::where('status', true)->withCount('products')->get();
        $featured = Product::active()->featured()->with('images')->take(8)->get();
        $testimonials = Testimonial::where('active', true)->take(6)->get();

        return view('web.home', compact('banners', 'categories', 'featured', 'testimonials'));
    }
}
