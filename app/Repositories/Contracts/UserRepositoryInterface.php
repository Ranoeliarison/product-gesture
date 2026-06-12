<?php

namespace App\Repositories\Contracts;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function findById(int $id): User;
    public function findByEmail(string $email): ?User;
    public function create(array $data): User;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
}
