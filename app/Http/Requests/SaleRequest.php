<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'kode' => 'required|uuid',
            'dibayar' => 'required|numeric|between:0,9999999999999',
            'waktu' => 'nullable|date',
            'items' => 'required|array|min:1|max:200',
            'items.*.product_id' => 'required|integer|distinct',
            'items.*.nama' => 'required|string|max:255',
            'items.*.harga' => 'required|numeric|between:0,9999999999',
            'items.*.jumlah' => 'required|integer|between:1,10000',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Keranjang masih kosong.',
            'items.*.jumlah.between' => 'Jumlah barang harus 1 sampai 10.000.',
        ];
    }
}
