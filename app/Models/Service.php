<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'cover_image', 'sort_order'])]
class Service extends Model
{
    use HasFactory;

    public function getCoverUrlAttribute(): ?string
    {
        return Media::url($this->cover_image);
    }
}
