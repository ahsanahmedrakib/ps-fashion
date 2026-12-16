<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products', [
            'products' => Product::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $products = Product::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $index = $products->search(fn (Product $item): bool => $item->is($product));

        return view('products.show', [
            'product' => $product->load('images'),
            'related' => $index === false
                ? $products->take(3)
                : $products->slice($index + 1)->concat($products->slice(0, $index))->take(3)->values(),
        ]);
    }
}
