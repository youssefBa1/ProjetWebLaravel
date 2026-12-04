<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['external_id', 'api_source', 'title', 'type', 'description', 'image_url', 'release_date'])]
class Media extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return ['release_date' => 'date'];
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
