<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfitSimulationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'scenario_name'          => ['required', 'string', 'max:100'],
            'simulated_sales_qty'    => ['required', 'integer', 'min:1'],
            // Kosong = pakai harga acuan dari pricing
            'selling_price_per_unit' => ['nullable', 'numeric', 'min:0'],
            'channel_fee_per_unit'   => ['nullable', 'numeric', 'min:0'],
            'extra_cost'             => ['nullable', 'numeric', 'min:0'],
        ];
    }
}