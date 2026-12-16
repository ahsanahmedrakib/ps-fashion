<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('site.services', []) as $index => $service) {
            Service::query()->updateOrCreate(
                ['title' => $service['title']],
                [
                    'description' => $service['description'],
                    'cover_image' => $service['image'] ?? null,
                    'sort_order' => $index,
                ],
            );
        }
    }
}
