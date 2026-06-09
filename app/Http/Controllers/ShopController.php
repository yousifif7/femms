<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->string('sort', 'name_asc')->toString();
        $search = $request->string('q')->trim()->toString();

        $query = Product::query()
            ->published()
            ->search($search ?: null)
            ->with(['images', 'category', 'variants']);

        $query = match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_desc' => $query->orderByDesc('name'),
            default => $query->orderBy('name'),
        };

        $products = $query->paginate(12)->withQueryString();

        return view('storefront.shop.index', [
            'products' => $products,
            'search' => $search,
            'sort' => $sort,
        ]);
    }
}
