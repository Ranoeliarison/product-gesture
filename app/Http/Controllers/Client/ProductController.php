<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    public function index(Request $request): View
    {
        $products = $this->productService->paginate(12, $request->only('search'));

        return view('client.products.index', compact('products'));
    }

    public function show(int $product): View
    {
        $product = $this->productService->findById($product);

        return view('client.products.show', compact('product'));
    }
}
