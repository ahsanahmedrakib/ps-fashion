<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()
                ->withCount('images')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'distinct', 'exists:products,id'],
        ]);

        foreach ($validated['order'] as $position => $id) {
            Product::query()->whereKey($id)->update(['sort_order' => $position]);
        }

        return response()->json(['status' => 'ok']);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->validateProduct($request);

        $product = Product::create($this->payloadFrom($request));

        $this->storeCover($request, $product);
        $this->storeGallery($request, $product);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'The product category has been created.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product->load('images'),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->validateProduct($request);

        $product->update($this->payloadFrom($request, $product));

        $this->storeCover($request, $product);
        $this->storeGallery($request, $product);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'The product category has been updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete-content');

        Media::delete($product->cover_image);
        Media::delete($product->cover_image_2);

        foreach ($product->images as $image) {
            Media::delete($image->path);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'The product category has been deleted.');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        Media::delete($image->path);
        $image->delete();

        return back()->with('success', 'The gallery image has been removed.');
    }

    private function validateProduct(Request $request): void
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140'],
            'summary' => ['nullable', 'string', 'max:500'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cover_2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'overview' => ['nullable', 'string'],
            'children' => ['nullable', 'string'],
            'highlights' => ['nullable', 'string'],
            'specs' => ['nullable', 'string'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payloadFrom(Request $request, ?Product $product = null): array
    {
        return [
            'name' => (string) $request->input('name'),
            'slug' => $this->uniqueSlug((string) ($request->input('slug') ?: $request->input('name')), $product),
            'summary' => $request->input('summary'),
            'show_in_nav' => $request->boolean('show_in_nav'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) $request->input('sort_order', 0),
            'overview' => $request->input('overview'),
            'children' => $this->splitList((string) $request->input('children'), ','),
            'highlights' => $this->splitList((string) $request->input('highlights'), "\n"),
            'specs' => $this->parseSpecs((string) $request->input('specs')),
        ];
    }

    private function storeCover(Request $request, Product $product): void
    {
        foreach (['cover' => 'cover_image', 'cover_2' => 'cover_image_2'] as $input => $column) {
            if (! $request->hasFile($input)) {
                continue;
            }

            Media::delete($product->{$column});
            $product->{$column} = Media::store($request->file($input), 'products');
            $product->save();
        }
    }

    private function storeGallery(Request $request, Product $product): void
    {
        $start = (int) $product->images()->max('sort_order');

        foreach ($request->file('gallery', []) as $index => $file) {
            $product->images()->create([
                'path' => Media::store($file, 'products/gallery'),
                'sort_order' => $start + $index + 1,
            ]);
        }
    }

    private function uniqueSlug(string $value, ?Product $product = null): string
    {
        $base = Str::slug($value) ?: 'product';
        $slug = $base;
        $suffix = 2;

        while (Product::query()
            ->where('slug', $slug)
            ->when($product, fn ($query) => $query->whereKeyNot($product->id))
            ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    /**
     * @return list<string>
     */
    private function splitList(string $value, string $separator): array
    {
        return collect(explode($separator, $value))
            ->map(fn (string $item): string => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return list<array{label: string, value: string}>
     */
    private function parseSpecs(string $value): array
    {
        return collect(preg_split('/\R/', $value))
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->map(function (string $line): array {
                [$label, $specValue] = array_pad(explode('|', $line, 2), 2, '');

                return ['label' => trim($label), 'value' => trim($specValue)];
            })
            ->filter(fn (array $spec): bool => $spec['label'] !== '')
            ->values()
            ->all();
    }
}
