<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 99999),
            'summary' => fake()->sentence(12),
            'cover_image' => null,
            'cover_image_2' => null,
            'show_in_nav' => true,
            'is_active' => true,
            'sort_order' => 0,
            'overview' => fake()->paragraph(),
            'children' => ['T-Shirts', 'Hoodies'],
            'highlights' => ['Quality checked'],
            'specs' => [['label' => 'Typical MOQ', 'value' => '1,000 pcs']],
        ];
    }
}
