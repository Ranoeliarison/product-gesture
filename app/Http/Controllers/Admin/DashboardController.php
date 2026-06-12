<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use App\Services\ProductService;
use App\Services\StockMouvementService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly CategoryService $categoryService,
        private readonly StockMouvementService $stockService,
    ) {}

    public function index(): View
    {
        $stats = [
            'products_count'    => $this->productService->paginate(1)->total(),
            'categories_count'  => $this->categoryService->all()->count(),
            'recent_products'   => $this->productService->paginate(5)->items(),
            'recent_mouvements' => $this->stockService->paginate(5)->items(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
