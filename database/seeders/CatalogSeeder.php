<?php

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $women = Category::updateOrCreate(
            ['slug' => 'women'],
            [
                'name' => 'Women',
                'description' => 'Women\'s clothing and accessories.',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $men = Category::updateOrCreate(
            ['slug' => 'men'],
            [
                'name' => 'Men',
                'description' => 'Men\'s clothing and accessories.',
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'accessories'],
            [
                'parent_id' => $women->id,
                'name' => 'Accessories',
                'description' => 'Bags, jewelry, and more.',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $products = [
            [
                'category_id' => $women->id,
                'name' => 'Classic Linen Blouse',
                'slug' => 'classic-linen-blouse',
                'sku' => 'FEMMS-BLOUSE-001',
                'short_description' => 'Lightweight linen blouse for everyday wear.',
                'description' => 'A timeless linen blouse with a relaxed fit. Perfect for warm weather and easy layering.',
                'price' => 49.99,
                'compare_at_price' => 64.99,
                'stock' => 120,
            ],
            [
                'category_id' => $women->id,
                'name' => 'High-Rise Wide Leg Trousers',
                'slug' => 'high-rise-wide-leg-trousers',
                'sku' => 'FEMMS-TROUSER-001',
                'short_description' => 'Tailored wide leg trousers with a high-rise waist.',
                'description' => 'Elegant wide leg trousers crafted from a soft stretch blend. Features side pockets and a concealed zip.',
                'price' => 79.99,
                'compare_at_price' => null,
                'stock' => 85,
            ],
            [
                'category_id' => $men->id,
                'name' => 'Essential Cotton T-Shirt',
                'slug' => 'essential-cotton-t-shirt',
                'sku' => 'FEMMS-TEE-001',
                'short_description' => 'Premium cotton crew neck tee.',
                'description' => 'A wardrobe staple made from 100% organic cotton. Soft, breathable, and built to last.',
                'price' => 29.99,
                'compare_at_price' => 39.99,
                'stock' => 200,
            ],
            [
                'category_id' => $men->id,
                'name' => 'Slim Fit Chino Pants',
                'slug' => 'slim-fit-chino-pants',
                'sku' => 'FEMMS-CHINO-001',
                'short_description' => 'Versatile slim fit chinos for work or weekend.',
                'description' => 'Classic chino pants with a modern slim fit. Available in neutral tones that pair with everything.',
                'price' => 59.99,
                'compare_at_price' => null,
                'stock' => 150,
            ],
        ];

        foreach ($products as $productData) {
            Product::updateOrCreate(
                ['sku' => $productData['sku']],
                array_merge($productData, [
                    'status' => ProductStatus::Published,
                    'meta_title' => $productData['name'].' | Femms',
                    'meta_description' => Str::limit($productData['short_description'], 160),
                ])
            );
        }

        $tee = Product::where('sku', 'FEMMS-TEE-001')->first();

        if ($tee) {
            $variants = [
                ['name' => 'Small / White', 'sku' => 'FEMMS-TEE-001-S-W', 'price' => 29.99, 'stock' => 50, 'options' => ['size' => 'S', 'color' => 'White']],
                ['name' => 'Medium / White', 'sku' => 'FEMMS-TEE-001-M-W', 'price' => 29.99, 'stock' => 75, 'options' => ['size' => 'M', 'color' => 'White']],
                ['name' => 'Large / Navy', 'sku' => 'FEMMS-TEE-001-L-N', 'price' => 31.99, 'stock' => 40, 'options' => ['size' => 'L', 'color' => 'Navy']],
            ];

            foreach ($variants as $variantData) {
                ProductVariant::updateOrCreate(
                    ['sku' => $variantData['sku']],
                    array_merge($variantData, ['product_id' => $tee->id])
                );
            }
        }
    }
}
