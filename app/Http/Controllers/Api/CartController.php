<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CalculateCartRequest;
use App\Http\Requests\Api\ValidateDiscountRequest;
use App\Http\Resources\CartCalculationResource;
use App\Services\CartService;
use App\Services\DiscountService;
use Illuminate\Http\JsonResponse;

/**
 * Stateless cart arithmetic. Nothing is stored, ordered or charged.
 */
class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly DiscountService $discounts,
    ) {}

    /** POST /api/cart/calculate {lines:[{product_id, size?, color?, quantity}], governorate?, discount_code?} */
    public function calculate(CalculateCartRequest $request): CartCalculationResource
    {
        $discount = $this->discounts->isValid($request->validated('discount_code'));
        $totals = $this->cart->totals($request->lines(), $request->validated('governorate'), $discount);

        return new CartCalculationResource([
            'totals' => $totals,
            'payment' => $this->cart->paymentBreakdown($totals->total),
            'discount' => $discount,
        ]);
    }

    /** POST /api/cart/validate-discount {code} */
    public function validateDiscount(ValidateDiscountRequest $request): JsonResponse
    {
        $valid = $this->discounts->isValid($request->validated('code'));

        return response()->json(['data' => [
            'valid' => $valid,
            'percent' => $valid ? $this->discounts->percent() : 0,
            'message' => $valid ? __('t2.cart.discount_applied') : __('t2.cart.discount_invalid'),
        ]]);
    }
}
