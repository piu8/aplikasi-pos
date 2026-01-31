<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_barang' => [
                'required',
                Rule::unique('barangs', 'kode_barang')
                    ->ignore($this->barang),
            ],
            'nama_barang' => 'required|string|max:255',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'tanggal_expired' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_barang.required' => 'Kode Barang wajib diisi',
            'kode_barang.unique'   => 'Kode Barang sudah terdaftar',
            'nama_barang.required'    => 'Nama Barang wajib diisi',
            'harga_beli.required'      => 'Harga Beli wajib diisi',
            'harga_jual.required'      => 'Harga Jual wajib diisi',
            'stock.required'      => 'Stok wajib diisi',
        ];
    }
}
