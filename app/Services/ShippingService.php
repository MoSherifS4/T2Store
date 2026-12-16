<?php

namespace App\Services;

/**
 * shippingFee(governorateId):
 *   not a known governorate (including empty / not chosen) -> 0
 *   cairo                                                  -> 100
 *   any other governorate (Giza included)                  -> 150
 */
class ShippingService
{
    public function __construct(private readonly CatalogService $catalog) {}

    public function fee(?string $governorateCode): int
    {
        if ($governorateCode === null || ! $this->catalog->governorateExists($governorateCode)) {
            return 0;
        }

        return $governorateCode === config('t2.shipping.cairo_code')
            ? (int) config('t2.shipping.cairo_fee')
            : (int) config('t2.shipping.other_fee');
    }
}
