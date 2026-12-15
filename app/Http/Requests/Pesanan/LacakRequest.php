<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;

class LacakRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z]{3}-?\d{1,6}$/'],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.regex' => 'Kode pesanan seperti BKI-0001.',
            'phone.regex' => 'Nomor WhatsApp harus diawali 08 atau +62.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => strtoupper(trim((string) $this->code)),
            'phone' => preg_replace('/[\s-]/', '', (string) $this->phone),
        ]);
    }
}