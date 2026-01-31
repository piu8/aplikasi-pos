<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'supplier_no' => [
                'required',
                Rule::unique('suppliers', 'supplier_no')
                    ->ignore($this->supplier),
            ],
            'nama_pic' => 'required|string|max:255',
            'alamat' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'supplier_no.required' => 'No Supplier wajib diisi',
            'supplier_no.unique'   => 'No Supplier sudah terdaftar',
            'nama_pic.required'    => 'Nama PIC wajib diisi',
            'alamat.required'      => 'Alamat wajib diisi',
        ];
    }
}
