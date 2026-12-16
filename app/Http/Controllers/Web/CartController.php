<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartSummaryResource;
use App\Services\CartService;
use App\Services\CatalogService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __invoke(Request $request, CartService $cart, CatalogService $catalog): View
    {
        $summary = $cart->summary();

        return view('cart.show', [
            'summary' => $summary,
            'summaryJson' => (new CartSummaryResource($summary))->resolve($request),
            'governorates' => $catalog->governorates(),
        ]);
    }
}
