<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedName;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $slug
 * @property string $name_ar
 * @property string $name_en
 * @property int $price
 * @property string $availability
 * @property array<int, string> $sizes
 * @property int $sort_order
 * @property-read Category $category
 * @property-read Color $color
 */
class Product extends Model
{
    use HasLocalizedName;

    public const READY = 'ready';

    public const PREORDER = 'preorder';

    protected $fillable = [
        'slug', 'name_ar', 'name_en', 'category_id', 'color_id',
        'price', 'availability', 'sizes', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'sizes' => 'array',
            'sort_order' => 'integer',
        ];
    }

    /** Products are addressed by their slug: /product/relaxed-jacket */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class);
    }

    public function isPreorder(): bool
    {
        return $this->availability === self::PREORDER;
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
