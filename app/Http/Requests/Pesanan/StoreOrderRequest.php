<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi form "Memesan Custom Cake" (include: nama & no HP, rasa & ukuran, ucapan & jadwal).
 */
class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'pelanggan';
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'min:3', 'max:100', 'not_regex:/@/', "regex:/^[\\pL\\s.'-]+$/u"],
            'customer_phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'product_id' => ['nullable', 'integer', Rule::exists('products', 'id')->where('is_custom_design', true)->where('is_active', true)->whereNull('deleted_at')],
            'flavor_id' => ['required', 'integer', Rule::exists('flavors', 'id')->where('is_active', true)],
            'cake_size_id' => ['required', 'integer', Rule::exists('cake_sizes', 'id')->where('is_active', true)],
            'cake_text' => ['nullable', 'string', 'max:40'],
            'pickup_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.now()->addDays(2)->toDateString(), 'before_or_equal:'.now()->addDays(60)->toDateString()],
            'pickup_time' => ['required', 'date_format:H:i', 'after_or_equal:08:00', 'before_or_equal:21:00'],
            'reference_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'decoration_notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.not_regex' => 'Nama pemesan tidak boleh diisi alamat email.',
            'customer_name.regex' => 'Nama pemesan hanya boleh berisi huruf dan spasi.',
            'customer_phone.regex' => 'Nomor WhatsApp harus diawali 08 atau +62, contoh 081234567890.',
            'pickup_date.after_or_equal' => 'Jadwal ambil paling cepat 2 hari dari hari ini, yaitu '.now()->addDays(2)->locale('id')->translatedFormat('j F Y').'.',
            'pickup_date.before_or_equal' => 'Jadwal ambil paling lambat 60 hari dari hari ini.',
            'pickup_time.after_or_equal' => 'Jam ambil mulai pukul 08.00.',
            'pickup_time.before_or_equal' => 'Jam ambil paling lambat pukul 21.00.',
            'flavor_id.required' => 'Pilih salah satu rasa kue.',
            'cake_size_id.required' => 'Pilih salah satu ukuran kue.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'customer_name' => trim((string) $this->customer_name),
            'customer_phone' => preg_replace('/[\s-]/', '', (string) $this->customer_phone),
        ]);
    }
}