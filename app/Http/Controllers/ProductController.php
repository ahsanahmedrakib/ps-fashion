<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(string $product): View
    {
        $products = collect(config('site.products'));
        $category = $products->firstWhere('slug', $product);

        abort_if($category === null, 404);

        $index = $products->search(fn (array $item): bool => $item['slug'] === $product);
        $related = $products->slice($index + 1)->concat($products->slice(0, $index))->take(3)->values();

        return view('products.show', [
            'product' => $category,
            'related' => $related,
        ]);
    }
}
