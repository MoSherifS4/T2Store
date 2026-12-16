<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Color;
use App\Models\Governorate;
use Illuminate\Database\Eloquent\Collection;

/**
 * Reference data: categories, colors, governorates. Memoised per request.
 */
class CatalogService
{
    /** @var array<string, Collection> */
    private array $cache = [];

    /** @return Collection<int, Category> */
    public function categories(): Collection
    {
        return $this->cache['categories'] ??= Category::ordered()->get();
    }

    /** @return Collection<int, Color> */
    public function colors(): Collection
    {
        return $this->cache['colors'] ??= Color::ordered()->get();
    }

    /** @return Collection<int, Governorate> */
    public function governorates(): Collection
    {
        return $this->cache['governorates'] ??= Governorate::ordered()->get();
    }

    public function color(string $code): ?Color
    {
        return $this->colors()->firstWhere('code', $code);
    }

    public function governorate(?string $code): ?Governorate
    {
        return $code === null ? null : $this->governorates()->firstWhere('code', $code);
    }

    public function governorateExists(string $code): bool
    {
        return $this->governorate($code) !== null;
    }

    /** @return list<string> */
    public function sizes(): array
    {
        return ['S', 'M', 'L', 'XL'];
    }
}
