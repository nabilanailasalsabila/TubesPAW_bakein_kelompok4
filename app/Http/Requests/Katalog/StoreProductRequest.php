<?php

namespace App\Http\Requests\Katalog;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id'      => ['required', 'integer', 'exists:categories,id'],
            'name'             => ['required', 'string', 'min:3', 'max:120', 'unique:products,name'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'price'            => ['required', 'integer', 'min:1000', 'max:10000000'],
            'stock'            => ['required', 'integer', 'min:0', 'max:9999'],
            'image'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_custom_design' => ['boolean'],
            'is_active'        => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'price.min'   => 'Harga minimal Rp 1.000.',
            'name.unique' => 'Nama produk sudah dipakai produk lain.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'price' => $this->price !== null
                ? (int) preg_replace('/\D/', '', (string) $this->price)
                : null,
            'is_custom_design' => $this->boolean('is_custom_design'),
            'is_active'        => $this->boolean('is_active'),
        ]);
    }
}