<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Category $category, Request $request)
    {
        abort_unless($category->is_active, 404);

        $sort = $request->string('sort', 'name_asc')->toString();
        $categoryIds = $category->descendantIds();

        $query = Product::query()
            ->published()
            ->whereIn('category_id', $categoryIds)
            ->with(['images', 'category', 'variants']);

        $query = match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_desc' => $query->orderByDesc('name'),
            default => $query->orderBy('name'),
        };

        $products = $query->paginate(12)->withQueryString();

        $category->load(['children' => fn ($query) => $query->active()->orderBy('sort_order')]);

        return view('storefront.categories.show', [
            'category' => $category,
            'products' => $products,
            'sort' => $sort,
        ]);
    }
}
