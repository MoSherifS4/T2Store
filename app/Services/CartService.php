<?php

namespace App\Services;

use App\Repositories\SessionCartRepository;
use App\Support\Cart\CartLine;
use App\Support\Cart\CartSummary;
use App\Support\Cart\CartTotals;
use App\Support\Cart\PaymentBreakdown;

/**
 * The demo bag. It never creates orders, reserves stock or takes payment.
 *
 * cartTotals(lines, governorate, discount):
 *   subtotal = sum(price(line.productId) * line.quantity)
 *   saving   = discount ? round(subtotal * 0.10) : 0
 *   shipping = lines.length ? shippingFee(governorate) : 0
 *   total    = subtotal - saving + shipping
 */
class CartService
{
    public function __construct(
        private readonly SessionCartRepository $store,
        private readonly ProductService $products,
        private readonly CatalogService $catalog,
        private readonly ShippingService $shipping,
        private readonly DiscountService $discounts,
        private readonly PaymentCalculationService $payments,
    ) {}

    /* ---------------------------------------------------------------
     | Calculations (the single implementation used by web + API)
     * --------------------------------------------------------------- */

    /**
     * @param  iterable<CartLine>  $lines
     */
    public function totals(iterable $lines, ?string $governorate, bool $discount): CartTotals
    {
        $lines = is_array($lines) ? array_values($lines) : iterator_to_array($lines, false);
        $prices = $this->products->pricesFor(array_map(fn (CartLine $l) => $l->productId, $lines));

        $subtotal = 0;
        foreach ($lines as $line) {
            $subtotal += ($prices[$line->productId] ?? 0) * $line->quantity;
        }

        $saving = $this->discounts->saving($subtotal, $discount);
        $shipping = count($lines) > 0 ? $this->shipping->fee($governorate) : 0;

        return new CartTotals($subtotal, $saving, $shipping, $subtotal - $saving + $shipping);
    }

    public function paymentBreakdown(int $total): PaymentBreakdown
    {
        return $this->payments->breakdown($total);
    }

    /* ---------------------------------------------------------------
     | Session bag
     * --------------------------------------------------------------- */

    /** Adding the same product + size + color again increases its quantity. */
    public function add(string $productId, string $size, string $color): void
    {
        $lines = $this->store->lines();
        $line = new CartLine($productId, $size, $color);
        $key = $line->key();

        $lines[$key] = isset($lines[$key])
            ? $lines[$key]->withQuantity($lines[$key]->quantity + 1)
            : $line;

        $this->store->saveLines($lines);
    }

    /** @return bool false when the line does not exist */
    public function setQuantity(string $key, int $quantity): bool
    {
        $lines = $this->store->lines();

        if (! isset($lines[$key])) {
            return false;
        }

        $lines[$key] = $lines[$key]->withQuantity($quantity); // minimum is 1
        $this->store->saveLines($lines);

        return true;
    }

    public function remove(string $key): bool
    {
        $lines = $this->store->lines();

        if (! isset($lines[$key])) {
            return false;
        }

        unset($lines[$key]);
        $this->store->saveLines($lines);

        return true;
    }

    public function count(): int
    {
        return array_sum(array_map(fn (CartLine $l) => $l->quantity, $this->store->lines()));
    }

    public function setGovernorate(?string $code): void
    {
        $this->store->saveGovernorate($code !== null && $this->catalog->governorateExists($code) ? $code : null);
    }

    /** @return bool whether the code was valid (and is now applied) */
    public function applyDiscount(?string $code): bool
    {
        $valid = $this->discounts->isValid($code);

        if ($valid) {
            $this->store->saveDiscount(true);
        }

        return $valid;
    }

    public function removeDiscount(): void
    {
        $this->store->saveDiscount(false);
    }

    public function setPaymentMethod(string $method): void
    {
        if ($this->payments->isValidMethod($method)) {
            $this->store->savePayment($method);
        }
    }

    public function summary(): CartSummary
    {
        $lines = $this->store->lines();
        $products = $this->products->all()->keyBy('slug');

        // Drop lines whose product no longer exists (e.g. after a re-seed).
        $lines = array_filter($lines, fn (CartLine $l) => $products->has($l->productId));

        $rows = [];
        foreach ($lines as $line) {
            $product = $products[$line->productId];
            $rows[] = [
                'line' => $line,
                'product' => $product,
                'color' => $this->catalog->color($line->color) ?? $product->color,
                'lineTotal' => $product->price * $line->quantity,
            ];
        }

        $governorate = $this->store->governorate();
        $discount = $this->store->discount();
        $totals = $this->totals($lines, $governorate, $discount);

        return new CartSummary(
            lines: $rows,
            count: array_sum(array_map(fn (CartLine $l) => $l->quantity, $lines)),
            totals: $totals,
            payment: $this->payments->breakdown($totals->total),
            governorate: $governorate,
            discount: $discount,
            paymentMethod: $this->store->payment(),
        );
    }
}
