<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cart\AddCartItemRequest;
use App\Http\Requests\Cart\ApplyDiscountRequest;
use App\Http\Requests\Cart\UpdateCartItemRequest;
use App\Http\Requests\Cart\UpdateCartPreferencesRequest;
use App\Http\Resources\CartSummaryResource;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * JSON endpoints that change the visitor's demo bag (session + CSRF protected).
 * Each one answers with the full, recalculated bag.
 */
class BagController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function show(Request $request): JsonResponse
    {
        return $this->summary($request);
    }

    public function store(AddCartItemRequest $request): JsonResponse
    {
        $data = $request->validated();
        $this->cart->add($data['product_id'], $data['size'], $data['color']);

        return $this->summary($request, 201);
    }

    public function update(UpdateCartItemRequest $request, string $key): JsonResponse
    {
        abort_unless($this->cart->setQuantity($key, (int) $request->validated('quantity')), 404, __('t2.api.line_not_found'));

        return $this->summary($request);
    }

    public function destroy(Request $request, string $key): JsonResponse
    {
        abort_unless($this->cart->remove($key), 404, __('t2.api.line_not_found'));

        return $this->summary($request);
    }

    public function preferences(UpdateCartPreferencesRequest $request): JsonResponse
    {
        if ($request->has('governorate')) {
            $this->cart->setGovernorate($request->validated('governorate'));
        }

        if ($request->has('payment')) {
            $this->cart->setPaymentMethod($request->validated('payment'));
        }

        return $this->summary($request);
    }

    public function applyDiscount(ApplyDiscountRequest $request): JsonResponse
    {
        if (! $this->cart->applyDiscount($request->validated('code'))) {
            return response()->json([
                'message' => __('t2.cart.discount_invalid'),
                'errors' => ['code' => [__('t2.cart.discount_invalid')]],
            ], 422);
        }

        return $this->summary($request, 200, __('t2.cart.discount_applied'));
    }

    public function removeDiscount(Request $request): JsonResponse
    {
        $this->cart->removeDiscount();

        return $this->summary($request);
    }

    private function summary(Request $request, int $status = 200, ?string $message = null): JsonResponse
    {
        $payload = ['data' => (new CartSummaryResource($this->cart->summary()))->resolve($request)];

        if ($message !== null) {
            $payload['message'] = $message;
        }

        return response()->json($payload, $status);
    }
}
