<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'summary',
    'cover_image',
    'cover_image_2',
    'show_in_nav',
    'is_active',
    'sort_order',
    'overview',
    'children',
    'highlights',
    'specs',
])]
class Product extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'show_in_nav' => 'boolean',
            'is_active' => 'boolean',
            'children' => 'array',
            'highlights' => 'array',
            'specs' => 'array',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function getCoverUrlAttribute(): ?string
    {
        return Media::url($this->cover_image);
    }

    public function getCoverUrl2Attribute(): ?string
    {
        return Media::url($this->cover_image_2);
    }

    /**
     * @return list<string>
     */
    public function overviewParagraphs(): array
    {
        return collect(preg_split('/\R{2,}/', (string) $this->overview))
            ->map(fn (string $paragraph): string => trim($paragraph))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return list<array{label: string, value: string}>
     */
    public function specList(): array
    {
        return collect($this->specs ?? [])
            ->filter(fn ($spec): bool => is_array($spec) && filled($spec['label'] ?? null))
            ->map(fn (array $spec): array => [
                'label' => (string) $spec['label'],
                'value' => (string) ($spec['value'] ?? ''),
            ])
            ->values()
            ->all();
    }
}
