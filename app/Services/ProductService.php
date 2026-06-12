<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
    ) {}

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->products->paginate($perPage, $filters);
    }

    public function findById(int $id): Product
    {
        return $this->products->findById($id);
    }

    public function create(array $data, ?UploadedFile $image = null): Product
    {
        if ($image) {
            $data['image_feature_path'] = $image->store('products', 'public');
        }

        return $this->products->create($data);
    }

    public function update(int $id, array $data, ?UploadedFile $image = null): Product
    {
        $product = $this->products->findById($id);

        if ($image) {
            if ($product->image_feature_path) {
                Storage::disk('public')->delete($product->image_feature_path);
            }
            $data['image_feature_path'] = $image->store('products', 'public');
        }

        return $this->products->update($product, $data);
    }

    public function delete(int $id): void
    {
        $product = $this->products->findById($id);

        if ($product->image_feature_path) {
            Storage::disk('public')->delete($product->image_feature_path);
        }

        $this->products->delete($product);
    }
}
