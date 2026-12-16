<?php

namespace App\Services;

/**
 * The only code is T2DEMO: 10% for arithmetic testing, not a real offer.
 */
class DiscountService
{
    public function isValid(?string $code): bool
    {
        return strtoupper(trim((string) $code)) === strtoupper((string) config('t2.discount.code'));
    }

    /** saving = discount ? round(subtotal * 0.10) : 0 */
    public function saving(int $subtotal, bool $applied): int
    {
        return $applied ? (int) round($subtotal * (float) config('t2.discount.rate')) : 0;
    }

    public function percent(): int
    {
        return (int) round((float) config('t2.discount.rate') * 100);
    }
}
