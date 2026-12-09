<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FlavorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:80', Rule::unique('flavors', 'name')->ignore($this->route('rasa'))],
            'description' => ['nullable', 'string', 'max:160'],
            'extra_price' => ['required', 'integer', 'min:0', 'max:1000000'],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Rasa dengan nama ini sudah ada.',
            'color.regex' => 'Pilih warna dari pemilih warna.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'extra_price' => $this->extra_price !== null ? (int) preg_replace('/\D/', '', (string) $this->extra_price) : null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}