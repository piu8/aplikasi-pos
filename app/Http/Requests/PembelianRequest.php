<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PembelianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'supplier_id' => 'required|exists:suppliers,id',

            'items' => 'required|array|min:1',

            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.qty' => 'required|numeric|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'supplier_id.required' => 'Supplier wajib dipilih',
            'items.required' => 'Minimal 1 barang harus diinput',
            'items.*.barang_id.required' => 'Barang wajib dipilih',
            'items.*.qty.min' => 'Qty minimal 1',
        ];
    }
}
