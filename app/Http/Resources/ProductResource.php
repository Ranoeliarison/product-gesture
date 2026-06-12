<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'sku'                => $this->sku,
            'description'        => $this->description,
            'price'              => $this->price,
            'stock_qte'          => $this->stock_qte,
            'image_feature_path' => $this->image_feature_path
                ? asset('storage/'.$this->image_feature_path)
                : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
