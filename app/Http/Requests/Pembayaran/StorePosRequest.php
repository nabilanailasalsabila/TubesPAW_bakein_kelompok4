<?php

namespace App\Http\Requests\Pembayaran;

use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validasi use case "Melayani Transaksi POS". Pemilik: Davina Farodisa
 */
class StorePosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'customer_name' => trim((string) $this->input('customer_name')) ?: null,
            'cash_received' => $this->filled('cash_received') ? (int) preg_replace('/\D/', '', (string) $this->input('cash_received')) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.product_id' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')->where('is_active', true)->where('is_custom_design', false)->whereNull('deleted_at')],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
            'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')->where('is_active', true)->where('for_pos', true)],
            'cash_received' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'customer_name' => ['nullable', 'string', 'max:100', 'not_regex:/@/'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $products = Product::whereIn('id', collect($this->input('items'))->pluck('product_id'))->get()->keyBy('id');
            $subtotal = 0;

            foreach ($this->input('items') as $i => $row) {
                $product = $products[$row['product_id']];

                if ($product->stock < (int) $row['qty']) {
                    $v->errors()->add("items.$i.qty", "Stok {$product->name} tinggal {$product->stock}.");
                }

                $subtotal += $product->price * (int) $row['qty'];
            }

            $total = $subtotal + (int) round($subtotal * 0.1);
            $method = PaymentMethod::find($this->input('payment_method_id'));

            if ($method?->type === 'tunai' && (int) $this->input('cash_received') < $total) {
                $v->errors()->add('cash_received', 'Uang diterima kurang dari total belanja '.rupiah($total).'.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Keranjang masih kosong. Pilih produk terlebih dahulu.',
            'items.*.product_id.exists' => 'Ada produk yang sudah tidak dijual.',
            'items.*.product_id.distinct' => 'Produk yang sama tercatat dua kali.',
            'payment_method_id.required' => 'Pilih metode pembayaran.',
            'customer_name.not_regex' => 'Nama pelanggan tidak boleh berupa alamat email.',
        ];
    }
}