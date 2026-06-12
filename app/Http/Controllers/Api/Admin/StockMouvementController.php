<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockMouvement\StoreStockMouvementRequest;
use App\Http\Resources\StockMouvementResource;
use App\Services\StockMouvementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StockMouvementController extends Controller
{
    public function __construct(private readonly StockMouvementService $stockService) {}

    public function index(): AnonymousResourceCollection
    {
        return StockMouvementResource::collection($this->stockService->paginate(15));
    }

    public function store(StoreStockMouvementRequest $request): JsonResponse
    {
        $mouvement = $this->stockService->create(
            $request->integer('product_id'),
            $request->only('qte', 'type', 'mouvement_date'),
        );

        return response()->json(new StockMouvementResource($mouvement), 201);
    }
}
