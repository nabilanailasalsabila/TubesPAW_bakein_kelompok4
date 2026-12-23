<?php

namespace App\Http\Requests\Pembayaran;

use App\Models\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi tambah/ubah metode pembayaran. Pemilik: Davina Farodisa
 */
class PaymentMethodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'account_number' => preg_replace('/\s+/', '', (string) $this->input('account_number')) ?: null,
            'for_online' => $this->boolean('for_online'),
            'for_pos' => $this->boolean('for_pos'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $method = $this->route('metode');
        $needsQris = $this->input('type') === 'qris' && ! $method?->qris_image;

        return [
            'name' => ['required', 'string', 'min:3', 'max:60', Rule::unique('payment_methods', 'name')->ignore($method?->id)],
            'type' => ['required', Rule::in(array_keys(PaymentMethod::TYPES))],
            'bank_name' => ['nullable', 'required_if:type,transfer', 'string', 'max:40'],
            'account_number' => ['nullable', 'required_if:type,transfer', 'regex:/^[0-9]{6,20}$/'],
            'account_name' => ['nullable', 'required_if:type,transfer', 'string', 'max:80'],
            'qris_image' => [$needsQris ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'for_online' => ['boolean'],
            'for_pos' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if (! $this->boolean('for_online') && ! $this->boolean('for_pos')) {
                $v->errors()->add('for_online', 'Pilih minimal satu tempat penggunaan: pesanan online atau Kasir POS.');
            }

            if ($this->input('type') === 'tunai' && $this->boolean('for_online')) {
                $v->errors()->add('for_online', 'Pembayaran tunai hanya bisa dipakai di Kasir POS.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'bank_name.required_if' => 'Nama bank wajib diisi untuk metode transfer.',
            'account_number.required_if' => 'Nomor rekening wajib diisi untuk metode transfer.',
            'account_number.regex' => 'Nomor rekening hanya berisi 6 sampai 20 digit angka.',
            'account_name.required_if' => 'Nama pemilik rekening wajib diisi untuk metode transfer.',
            'qris_image.required' => 'Unggah gambar QRIS agar pelanggan bisa memindai kode pembayaran.',
        ];
    }
}