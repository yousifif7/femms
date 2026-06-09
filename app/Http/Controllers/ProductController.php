<?php

namespace App\Http\Controllers;

use App\Enums\ProductStatus;
use App\Models\Product;

class ProductController extends Controller
{
    public function show(string $slug)
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('status', ProductStatus::Published)
            ->with(['images', 'category', 'variants'])
            ->firstOrFail();

        $reviews = $product->approvedReviews()->latest()->get();
        $averageRating = $product->averageRating();

        return view('storefront.products.show', compact('product', 'reviews', 'averageRating'));
    }
}
