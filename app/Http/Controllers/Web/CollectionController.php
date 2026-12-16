<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CatalogService;
use App\Services\ProductService;
use Illuminate\Contracts\View\View;

class CollectionController extends Controller
{
    public function __invoke(ProductService $products, CatalogService $catalog): View
    {
        return view('collection.index', [
            'products' => $products->all(),
            'categories' => $catalog->categories(),
            'colors' => $catalog->colors(),
            'sizes' => $catalog->sizes(),
        ]);
    }
}
