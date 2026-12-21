<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $code = $this->input('code');

        if (is_string($code)) {
            $this->merge(['code' => strtoupper(trim($code))]);
        }
    }

    public function rules(): array
    {
        $equipment = $this->route('equipment');

        return [
            'category_id' => 'required|integer|exists:categories,id',

            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('equipment', 'code')->ignore($equipment),
            ],

            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'condition' => 'required|in:baik,perlu servis,rusak',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.integer' => 'Kategori tidak valid.',
            'code.max' => 'Kode maksimal 255 karakter.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'brand.max' => 'Merek maksimal 255 karakter.',
            '*.string' => 'Isian harus berupa teks.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'code.required' => 'Kode barang wajib diisi.',
            'code.unique' => 'Kode barang sudah digunakan.',
            'name.required' => 'Nama barang wajib diisi.',
            'condition.required' => 'Kondisi barang wajib dipilih.',
            'condition.in' => 'Kondisi barang tidak valid.',
        ];
    }
}
