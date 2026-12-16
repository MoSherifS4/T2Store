<?php

namespace App\Support\Cart;

final readonly class CartTotals
{
    public function __construct(
        public int $subtotal,
        public int $saving,
        public int $shipping,
        public int $total,
    ) {}

    /** @return array{subtotal: int, saving: int, shipping: int, total: int} */
    public function toArray(): array
    {
        return [
            'subtotal' => $this->subtotal,
            'saving' => $this->saving,
            'shipping' => $this->shipping,
            'total' => $this->total,
        ];
    }
}
