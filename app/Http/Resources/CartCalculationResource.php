<?php

namespace App\Http\Resources;

use App\Support\Cart\CartTotals;
use App\Support\Cart\PaymentBreakdown;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Result of POST /api/cart/calculate.
 *
 * @property array{totals: CartTotals, payment: PaymentBreakdown, discount: bool} $resource
 */
class CartCalculationResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        /** @var CartTotals $totals */
        $totals = $this->resource['totals'];
        /** @var PaymentBreakdown $payment */
        $payment = $this->resource['payment'];

        return [
            'discount_applied' => $this->resource['discount'],
            'totals' => $totals->toArray(),
            'payment' => $payment->toArray(),
            'formatted' => [
                'subtotal' => Money::format($totals->subtotal),
                'saving' => Money::format($totals->saving),
                'shipping' => Money::format($totals->shipping),
                'total' => Money::format($totals->total),
                'onlineTotal' => Money::format($payment->onlineTotal),
                'deposit' => Money::format($payment->deposit),
                'balance' => Money::format($payment->balance),
            ],
        ];
    }
}
