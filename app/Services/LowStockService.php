<?php

namespace App\Services;

use App\Enums\ProductStatus;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;

class LowStockService
{
    public function threshold(): int
    {
        return config('store.low_stock_threshold', 10);
    }

    public function count(): int
    {
        return $this->items()->count();
    }

    public function items(): Collection
    {
        $threshold = $this->threshold();
        $items = collect();

        Product::query()
            ->where('status', ProductStatus::Published)
            ->whereDoesntHave('variants')
            ->where('stock', '<', $threshold)
            ->orderBy('stock')
            ->get(['id', 'name', 'sku', 'stock'])
            ->each(function (Product $product) use ($items) {
                $items->push([
                    'label' => $product->name,
                    'sku' => $product->sku,
                    'stock' => $product->stock,
                    'type' => 'Product',
                    'product_id' => $product->id,
                ]);
            });

        ProductVariant::query()
            ->where('stock', '<', $threshold)
            ->whereHas('product', fn ($query) => $query->where('status', ProductStatus::Published))
            ->with('product:id,name,sku')
            ->orderBy('stock')
            ->get()
            ->each(function (ProductVariant $variant) use ($items) {
                $items->push([
                    'label' => $variant->product->name.' — '.$variant->name,
                    'sku' => $variant->sku,
                    'stock' => $variant->stock,
                    'type' => 'Variant',
                    'product_id' => $variant->product_id,
                ]);
            });

        return $items->sortBy('stock')->values();
    }
}
