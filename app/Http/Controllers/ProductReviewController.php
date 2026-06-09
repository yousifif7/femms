<?php

namespace App\Http\Controllers;

use App\Enums\ProductStatus;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductReviewController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('status', ProductStatus::Published)
            ->firstOrFail();

        $rules = [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'body' => ['required', 'string', 'min:10', 'max:2000'],
        ];

        if (Auth::guest()) {
            $rules['author_name'] = ['required', 'string', 'max:255'];
            $rules['author_email'] = ['required', 'email', 'max:255'];
        }

        $validated = $request->validate($rules);

        if (Auth::check()) {
            $validated['author_name'] = Auth::user()->name;
            $validated['author_email'] = Auth::user()->email;
        }

        ProductReview::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'author_name' => $validated['author_name'],
            'author_email' => $validated['author_email'],
            'rating' => $validated['rating'],
            'body' => $validated['body'],
            'is_approved' => false,
        ]);

        return back()->with('success', 'Thank you! Your review will appear after moderation.');
    }
}
