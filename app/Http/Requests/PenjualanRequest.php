<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenjualanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => 'required|array|min:1',

            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.qty'       => 'required|numeric|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Minimal 1 barang harus dipilih',
            'items.*.barang_id.required' => 'Barang wajib dipilih',
            'items.*.qty.required' => 'Qty wajib diisi',
            'items.*.qty.min' => 'Qty minimal 1',
        ];
    }
}
