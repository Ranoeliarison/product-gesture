<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'sku', 'description', 'image_feature_path', 'price', 'stock_qte'])]
class Product extends Model
{
    public function stockMouvements(): HasMany
    {
        return $this->hasMany(StockMouvement::class);
    }

    protected function casts(): array
    {
        return [
            'price'     => 'decimal:2',
            'stock_qte' => 'integer',
        ];
    }
}
