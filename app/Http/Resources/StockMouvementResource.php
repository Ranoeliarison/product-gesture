<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockMouvementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'product_id'     => $this->product_id,
            'product'        => new ProductResource($this->whenLoaded('product')),
            'qte'            => $this->qte,
            'type'           => $this->type,
            'mouvement_date' => $this->mouvement_date,
            'created_at'     => $this->created_at,
        ];
    }
}
