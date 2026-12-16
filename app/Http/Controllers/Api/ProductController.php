<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ProductIndexRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $products) {}

    /** GET /api/products?q=&category=&size=&color=&price=&availability=&sort=&per_page=&page= */
    public function index(ProductIndexRequest $request): AnonymousResourceCollection
    {
        return ProductResource::collection(
            $this->products->paginate($request->filters(), $request->perPage())
        );
    }

    /** GET /api/products/{id} */
    public function show(string $id): ProductResource
    {
        $product = $this->products->findBySlug($id)
            ?? throw new NotFoundHttpException(__('t2.api.product_not_found'));

        return new ProductResource($product);
    }
}
