<?php

namespace App\Http\Requests\StockMouvement;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockMouvementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id'     => ['required', 'integer', 'exists:products,id'],
            'qte'            => ['required', 'integer', 'min:1'],
            'type'           => ['required', 'in:in,out'],
            'mouvement_date' => ['required', 'date'],
        ];
    }
}
