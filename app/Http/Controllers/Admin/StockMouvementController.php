<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockMouvement\StoreStockMouvementRequest;
use App\Services\ProductService;
use App\Services\StockMouvementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StockMouvementController extends Controller
{
    public function __construct(
        private readonly StockMouvementService $stockService,
        private readonly ProductService $productService,
    ) {}

    public function index(): View
    {
        $mouvements = $this->stockService->paginate(20);

        return view('admin.stock.index', compact('mouvements'));
    }

    public function create(): View
    {
        $products = $this->productService->paginate(500)->items();

        return view('admin.stock.create', compact('products'));
    }

    public function store(StoreStockMouvementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->stockService->create($data['product_id'], $data);

        return redirect()->route('admin.stock.index')
            ->with('success', 'Mouvement de stock enregistré.');
    }
}
