<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CakeSizeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    public function rules(): array
    {
        return [
            'diameter_cm' => ['required', 'integer', 'min:10', 'max:60', Rule::unique('cake_sizes', 'diameter_cm')->ignore($this->route('ukuran'))],
            'portions' => ['required', 'integer', 'min:1', 'max:200'],
            'price' => ['required', 'integer', 'min:10000', 'max:20000000'],
            'is_popular' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return ['diameter_cm.unique' => 'Ukuran dengan diameter ini sudah ada.'];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'price' => $this->price !== null ? (int) preg_replace('/\D/', '', (string) $this->price) : null,
            'is_popular' => $this->boolean('is_popular'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}