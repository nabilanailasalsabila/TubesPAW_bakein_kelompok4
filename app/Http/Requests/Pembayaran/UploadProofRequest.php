<?php

namespace App\Http\Requests\Pembayaran;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi use case "Membayar Pesanan" (Memilih Metode dan Mengunggah Bukti).
 * Pemilik: Davina Farodisa
 */
class UploadProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('pay', $this->route('order')) ?? false;
    }

    public function rules(): array
    {
        return [
            'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')->where('is_active', true)->where('for_online', true)],
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method_id.required' => 'Pilih metode pembayaran yang kamu gunakan.',
            'payment_method_id.exists' => 'Metode pembayaran tidak tersedia untuk pesanan online.',
            'proof_image.required' => 'Unggah foto atau tangkapan layar bukti pembayaran.',
            'proof_image.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ];
    }
}
