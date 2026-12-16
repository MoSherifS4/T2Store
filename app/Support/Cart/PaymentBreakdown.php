<?php

namespace App\Support\Cart;

final readonly class PaymentBreakdown
{
    public function __construct(
        public int $onlineTotal,
        public int $deposit,
        public int $balance,
    ) {}

    /** @return array{onlineTotal: int, deposit: int, balance: int} */
    public function toArray(): array
    {
        return [
            'onlineTotal' => $this->onlineTotal,
            'deposit' => $this->deposit,
            'balance' => $this->balance,
        ];
    }
}
