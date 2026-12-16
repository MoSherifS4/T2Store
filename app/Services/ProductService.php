<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Support\ProductFilters;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    /** @return Collection<int, Product> every product in the default (catalog) order */
    public function all(): Collection
    {
        return Product::with(['category', 'color'])->ordered()->get();
    }

    public function findBySlug(string $slug): ?Product
    {
        return Product::with(['category', 'color'])->where('slug', $slug)->first();
    }

    public function paginate(ProductFilters $filters, ?int $perPage = null): LengthAwarePaginator
    {
        $max = (int) config('t2.products_max_per_page');
        $perPage = min(max(1, $perPage ?? (int) config('t2.products_per_page')), $max);

        return $this->query($filters)->paginate($perPage)->withQueryString();
    }

    /**
     * Category, search, size, color, price and availability combine with AND.
     * Ties in a price sort keep the catalog order (like a stable sort).
     */
    public function query(ProductFilters $filters): Builder
    {
        $query = Product::query()->with(['category', 'color']);

        if ($filters->category !== Category::ALL) {
            $query->whereRelation('category', 'code', $filters->category);
        }

        if ($filters->query !== '') {
            $term = '%'.addcslashes($filters->query, '%_\\').'%';
            $query->where(fn (Builder $q) => $q
                ->where('name_ar', 'like', $term)
                ->orWhere('name_en', 'like', $term));
        }

        if ($filters->size !== 'all') {
            $query->whereJsonContains('sizes', $filters->size);
        }

        if ($filters->color !== 'all') {
            $query->whereRelation('color', 'code', $filters->color);
        }

        match ($filters->price) {
            ProductFilters::PRICE_UNDER => $query->where('price', '<', ProductFilters::PRICE_THRESHOLD),
            ProductFilters::PRICE_OVER => $query->where('price', '>=', ProductFilters::PRICE_THRESHOLD),
            default => null,
        };

        if ($filters->availability !== 'all') {
            $query->where('availability', $filters->availability);
        }

        match ($filters->sort) {
            'price-asc' => $query->orderBy('price'),
            'price-desc' => $query->orderByDesc('price'),
            default => null,
        };

        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @param  list<string>  $slugs
     * @return array<string, int> slug => price
     */
    public function pricesFor(array $slugs): array
    {
        if ($slugs === []) {
            return [];
        }

        return Product::whereIn('slug', array_unique($slugs))->pluck('price', 'slug')
            ->map(fn ($price) => (int) $price)
            ->all();
    }
}
