<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InventoryService
{
    public function validateOrderStock(Order $order): void
    {
        $order->loadMissing(['items.product', 'items.variant']);

        foreach ($order->items as $item) {
            if ($item->product_variant_id) {
                $variant = $item->variant;

                if (! $variant || $variant->stock < $item->quantity) {
                    throw new RuntimeException(
                        "Insufficient stock for {$item->product_name}".($item->variant_name ? " ({$item->variant_name})" : '').'.'
                    );
                }

                continue;
            }

            $product = $item->product;

            if (! $product || $product->stock < $item->quantity) {
                throw new RuntimeException("Insufficient stock for {$item->product_name}.");
            }
        }
    }

    public function deductForOrder(Order $order): void
    {
        $order->loadMissing(['items.product', 'items.variant']);

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                if ($item->product_variant_id) {
                    ProductVariant::query()
                        ->whereKey($item->product_variant_id)
                        ->lockForUpdate()
                        ->first()
                        ?->decrement('stock', $item->quantity);

                    continue;
                }

                Product::query()
                    ->whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first()
                    ?->decrement('stock', $item->quantity);
            }
        });
    }
}
