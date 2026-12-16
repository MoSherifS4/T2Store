<?php

namespace App\Support\Cart;

use App\Models\Color;
use App\Models\Product;

/**
 * Everything the bag page and the header badge need, already calculated.
 */
final readonly class CartSummary
{
    /**
     * @param  list<array{line: CartLine, product: Product, color: Color, lineTotal: int}>  $lines
     */
    public function __construct(
        public array $lines,
        public int $count,
        public CartTotals $totals,
        public PaymentBreakdown $payment,
        public ?string $governorate,
        public bool $discount,
        public string $paymentMethod,
    ) {}

    public function isEmpty(): bool
    {
        return $this->lines === [];
    }
}
