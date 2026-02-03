<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'activity_id' => 'required|exists:activities,id',
            'date' => 'required|date|before_or_equal:today',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1|max:999999999999',
            'receipt_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'activity_id.required' => 'Kegiatan wajib dipilih.',
            'activity_id.exists' => 'Kegiatan tidak valid.',
            'date.required' => 'Tanggal wajib diisi.',
            'date.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
            'description.required' => 'Keterangan wajib diisi.',
            'description.max' => 'Keterangan maksimal 255 karakter.',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.numeric' => 'Nominal harus berupa angka.',
            'amount.min' => 'Nominal minimal Rp 1.',
            'amount.max' => 'Nominal terlalu besar.',
            'receipt_photo.image' => 'File harus berupa gambar.',
            'receipt_photo.mimes' => 'Format foto harus: jpeg, png, atau jpg.',
            'receipt_photo.max' => 'Ukuran foto maksimal 2MB.',
        ];
    }
}