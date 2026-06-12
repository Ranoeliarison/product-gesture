<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $products = $this->productService->paginate(15, $request->only('search'));

        return ProductResource::collection($products);
    }

    public function show(int $product): JsonResponse
    {
        return response()->json(new ProductResource($this->productService->findById($product)));
    }
}
