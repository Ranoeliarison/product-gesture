<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    public function __construct(
        private readonly CategoryRepositoryInterface $categories,
    ) {}

    public function all(): Collection
    {
        return $this->categories->all();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->categories->paginate($perPage);
    }

    public function findById(int $id): Category
    {
        return $this->categories->findById($id);
    }

    public function create(array $data): Category
    {
        return $this->categories->create($data);
    }

    public function update(int $id, array $data): Category
    {
        $category = $this->categories->findById($id);

        return $this->categories->update($category, $data);
    }

    public function delete(int $id): void
    {
        $category = $this->categories->findById($id);
        $this->categories->delete($category);
    }
}
