<?php

namespace App\Support;

/**
 * Collection filters. All of them combine with AND.
 */
final readonly class ProductFilters
{
    public const PRICE_UNDER = 'under-700';

    public const PRICE_OVER = '700-plus';

    public const PRICE_THRESHOLD = 700;

    public const SORTS = ['default', 'price-asc', 'price-desc'];

    public function __construct(
        public string $query = '',
        public string $category = 'all',
        public string $size = 'all',
        public string $color = 'all',
        public string $price = 'all',
        public string $availability = 'all',
        public string $sort = 'default',
    ) {}

    /** @param array<string, mixed> $input */
    public static function fromArray(array $input): self
    {
        return new self(
            query: trim((string) ($input['q'] ?? $input['query'] ?? '')),
            category: (string) ($input['category'] ?? 'all') ?: 'all',
            size: (string) ($input['size'] ?? 'all') ?: 'all',
            color: (string) ($input['color'] ?? 'all') ?: 'all',
            price: (string) ($input['price'] ?? 'all') ?: 'all',
            availability: (string) ($input['availability'] ?? 'all') ?: 'all',
            sort: (string) ($input['sort'] ?? 'default') ?: 'default',
        );
    }
}
