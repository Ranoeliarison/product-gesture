<?php

namespace App\Repositories\Eloquent;

use App\Models\StockMouvement;
use App\Repositories\Contracts\StockMouvementRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StockMouvementRepository implements StockMouvementRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return StockMouvement::with('product')
            ->orderBy('mouvement_date', 'desc')
            ->paginate($perPage);
    }

    public function paginateForProduct(int $productId, int $perPage = 15): LengthAwarePaginator
    {
        return StockMouvement::where('product_id', $productId)
            ->orderBy('mouvement_date', 'desc')
            ->paginate($perPage);
    }

    public function create(array $data): StockMouvement
    {
        return StockMouvement::create($data);
    }
}
