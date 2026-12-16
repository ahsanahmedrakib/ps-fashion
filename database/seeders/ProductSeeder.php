<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('site.products', []) as $index => $product) {
            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                [
                    'name' => $product['name'],
                    'summary' => $product['summary'] ?? null,
                    'cover_image' => $product['image'] ?? null,
                    'show_in_nav' => $product['nav'] ?? true,
                    'is_active' => true,
                    'sort_order' => $index,
                    'overview' => implode("\n\n", $product['overview'] ?? []),
                    'children' => $product['children'] ?? [],
                    'highlights' => $product['highlights'] ?? [],
                    'specs' => $product['specs'] ?? [],
                ],
            );
        }
    }
}
