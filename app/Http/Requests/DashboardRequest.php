<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DashboardRequest extends FormRequest
{
    public function authorize(): bool
    {
        // semua user diizinkan mengakses dashboard
        return true;
    }

    public function rules(): array
    {
        return [
            'from' => 'nullable|date',
            'to'   => 'nullable|date|after_or_equal:from',
        ];
    }

    public function messages(): array
    {
        return [
            'to.after_or_equal' => 'Tanggal "Sampai" harus sama atau lebih besar dari "Dari".',
        ];
    }
}
