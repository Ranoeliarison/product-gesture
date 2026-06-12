<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Resources\StockMouvementResource;
use App\Services\ProductService;
use App\Services\StockMouvementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly StockMouvementService $stockService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $products = $this->productService->paginate(15, $request->only('search'));

        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->productService->create($request->except('image'), $request->file('image'));

        return response()->json(new ProductResource($product), 201);
    }

    public function show(int $product): JsonResponse
    {
        $product    = $this->productService->findById($product);
        $mouvements = $this->stockService->paginateForProduct($product->id, 10);

        return response()->json([
            'product'    => new ProductResource($product),
            'mouvements' => StockMouvementResource::collection($mouvements),
        ]);
    }

    public function update(UpdateProductRequest $request, int $product): JsonResponse
    {
        $product = $this->productService->update($product, $request->except('image'), $request->file('image'));

        return response()->json(new ProductResource($product));
    }

    public function destroy(int $product): JsonResponse
    {
        $this->productService->delete($product);

        return response()->json(['message' => 'Produit supprimé avec succès.']);
    }
}
