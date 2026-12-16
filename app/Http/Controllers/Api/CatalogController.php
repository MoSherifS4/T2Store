<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ColorResource;
use App\Http\Resources\GovernorateResource;
use App\Services\CatalogService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogController extends Controller
{
    public function __construct(private readonly CatalogService $catalog) {}

    /** GET /api/categories */
    public function categories(): AnonymousResourceCollection
    {
        return CategoryResource::collection($this->catalog->categories());
    }

    /** GET /api/colors */
    public function colors(): AnonymousResourceCollection
    {
        return ColorResource::collection($this->catalog->colors());
    }

    /** GET /api/governorates (exact dropdown order) */
    public function governorates(): AnonymousResourceCollection
    {
        return GovernorateResource::collection($this->catalog->governorates());
    }
}
