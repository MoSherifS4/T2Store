<?php

namespace App\Services;

use App\Support\Cart\PaymentBreakdown;

/**
 * paymentBreakdown(total):
 *   onlineTotal = max(0, total)
 *   deposit     = min(150, onlineTotal)
 *   balance     = onlineTotal - deposit
 */
class PaymentCalculationService
{
    public function breakdown(int $total): PaymentBreakdown
    {
        $onlineTotal = max(0, $total);
        $deposit = min((int) config('t2.payment.deposit'), $onlineTotal);

        return new PaymentBreakdown($onlineTotal, $deposit, $onlineTotal - $deposit);
    }

    public function depositAmount(): int
    {
        return (int) config('t2.payment.deposit');
    }

    public function isValidMethod(string $method): bool
    {
        return in_array($method, config('t2.payment.methods'), true);
    }
}
