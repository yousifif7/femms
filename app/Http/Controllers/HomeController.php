<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->active()
            ->roots()
            ->with('children')
            ->orderBy('sort_order')
            ->get();

        $featuredProducts = Product::query()
            ->published()
            ->with(['images', 'category', 'variants'])
            ->latest()
            ->take(8)
            ->get();

        return view('storefront.home', compact('categories', 'featuredProducts'));
    }
}
