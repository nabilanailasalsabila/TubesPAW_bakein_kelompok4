<?php

namespace App\Http\Requests\Pembayaran;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Filter use case "Membuat Laporan". Pemilik: Davina Farodisa
 */
class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'channel' => ['nullable', 'in:online,pos'],
        ];
    }

    public function messages(): array
    {
        return ['to.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.'];
    }

    public function from(): string
    {
        return $this->validated('from') ?? now()->startOfMonth()->toDateString();
    }

    public function to(): string
    {
        return $this->validated('to') ?? now()->toDateString();
    }
}