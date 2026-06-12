<?php

namespace App\Services;

use App\Models\StockMouvement;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\StockMouvementRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StockMouvementService
{
    public function __construct(
        private readonly StockMouvementRepositoryInterface $mouvements,
        private readonly ProductRepositoryInterface $products,
    ) {}

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->mouvements->paginate($perPage);
    }

    public function paginateForProduct(int $productId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->mouvements->paginateForProduct($productId, $perPage);
    }

    public function create(int $productId, array $data): StockMouvement
    {
        $mouvement = $this->mouvements->create([
            'product_id'     => $productId,
            'qte'            => $data['qte'],
            'type'           => $data['type'],
            'mouvement_date' => $data['mouvement_date'],
        ]);

        // Synchronise le stock_qte dénormalisé sur le produit
        $product = $this->products->findById($productId);
        $delta   = $data['type'] === 'in' ? $data['qte'] : -$data['qte'];

        $this->products->update($product, [
            'stock_qte' => max(0, $product->stock_qte + $delta),
        ]);

        return $mouvement;
    }
}
