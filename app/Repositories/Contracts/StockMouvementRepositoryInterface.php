<?php

namespace App\Repositories\Contracts;

use App\Models\StockMouvement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface StockMouvementRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function paginateForProduct(int $productId, int $perPage = 15): LengthAwarePaginator;
    public function create(array $data): StockMouvement;
}
