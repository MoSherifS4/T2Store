<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CatalogService;
use App\Services\ProductService;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public function __invoke(string $id, ProductService $products, CatalogService $catalog): Response
    {
        $product = $products->findBySlug($id);

        if ($product === null) {
            return response()->view('product.missing', [], 404);
        }

        return response()->view('product.show', [
            'product' => $product,
            'colors' => $catalog->colors(),
            'sizes' => $product->sizes,
        ]);
    }
}
