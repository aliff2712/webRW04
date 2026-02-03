<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IncomeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => 'required|date|before_or_equal:today',
            'source' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1|max:999999999999',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'Tanggal wajib diisi.',
            'date.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
            'source.required' => 'Sumber pemasukan wajib diisi.',
            'source.max' => 'Sumber pemasukan maksimal 255 karakter.',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.numeric' => 'Nominal harus berupa angka.',
            'amount.min' => 'Nominal minimal Rp 1.',
            'amount.max' => 'Nominal terlalu besar.',
            'notes.max' => 'Keterangan maksimal 1000 karakter.',
        ];
    }
}