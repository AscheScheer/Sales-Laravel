<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
            'product' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'unit_price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999.99'],
            'sold_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:1900-01-01', 'before_or_equal:today'],
        ];
    }

    public function attributes(): array
    {
        return ['brand_id' => 'brand', 'sold_on' => 'sale date'];
    }

    public function saleData(): array
    {
        return $this->safe()->except('unit_price') + [
            'unit_price_cents' => (int) round($this->validated('unit_price') * 100),
        ];
    }
}
