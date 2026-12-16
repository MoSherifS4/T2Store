<?php

namespace App\Http\Resources;

use App\Support\Cart\CartSummary;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The session bag as the browser sees it. Every amount is already formatted
 * for the active language so the page never recalculates or reformats money.
 *
 * @property CartSummary $resource
 */
class CartSummaryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $s = $this->resource;

        return [
            'count' => $s->count,
            'governorate' => $s->governorate,
            'discount' => $s->discount,
            'payment_method' => $s->paymentMethod,
            'lines' => array_map(fn (array $row) => [
                'key' => $row['line']->key(),
                'product_id' => $row['product']->slug,
                'name' => $row['product']->localizedName(),
                'size' => $row['line']->size,
                'color' => $row['color']->code,
                'color_name' => $row['color']->localizedName(),
                'quantity' => $row['line']->quantity,
                'unit_price' => $row['product']->price,
                'line_total' => $row['lineTotal'],
                'line_total_formatted' => Money::format($row['lineTotal']),
            ], $s->lines),
            'totals' => $s->totals->toArray(),
            'payment' => $s->payment->toArray(),
            'formatted' => [
                'subtotal' => Money::format($s->totals->subtotal),
                'saving' => Money::format($s->totals->saving),
                'shipping' => Money::format($s->totals->shipping),
                'total' => Money::format($s->totals->total),
                'onlineTotal' => Money::format($s->payment->onlineTotal),
                'deposit' => Money::format($s->payment->deposit),
                'balance' => Money::format($s->payment->balance),
            ],
        ];
    }
}
