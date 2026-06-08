<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'status' => 'required|string|in:aktif,tidak aktif',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama product wajib diisi',
            'name.string' => 'Nama product harus berupa string',
            'name.max' => 'Nama roduct tidak boleh lebih dari 255 kata',
            'price.required' => 'Harga product wajib diisi',
            'price.numeric' => 'Harga product harus berupa angka',
            'stock.required' => 'Stock productwajib diisi',
            'stock.integer' => 'Stock product harus berupa angka',
            'stock.min' => 'Stock product minimal 0',
        ];
    }
}
