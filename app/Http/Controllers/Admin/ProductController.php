<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Services\StockMouvementService;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
        private readonly StockMouvementService $stockService,
    ) {}

    public function index(Request $request): View
    {
        $products = $this->productService->paginate(15, $request->only('search'));

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->productService->create($request->except('image'), $request->file('image'));

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit créé avec succès.');
    }

    public function show(int $product): View
    {
        $product    = $this->productService->findById($product);
        $mouvements = $this->stockService->paginateForProduct($product->id, 10);

        return view('admin.products.show', compact('product', 'mouvements'));
    }

    public function edit(int $product): View
    {
        $product = $this->productService->findById($product);

        return view('admin.products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, int $product): RedirectResponse
    {
        $this->productService->update($product, $request->except(['image', '_method']), $request->file('image'));

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy(int $product): RedirectResponse
    {
        $this->productService->delete($product);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }
}
