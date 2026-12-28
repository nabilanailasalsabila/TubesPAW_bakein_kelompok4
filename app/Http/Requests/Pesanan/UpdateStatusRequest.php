<?php

namespace App\Http\Requests\Pesanan;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi use case "Memperbarui Produksi" / "Mengubah Status Pesanan".
 */
class UpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isInternal() ?? false;
    }

    public function rules(): array
    {
        $order = $this->route('order');
        $allowed = isset(Order::NEXT_PRODUCTION[$order->status]) ? [Order::NEXT_PRODUCTION[$order->status]] : [];

        return [
            'status' => ['required', Rule::in($allowed)],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return ['status.in' => 'Status tidak bisa diubah ke tahap tersebut. Pesanan harus melewati tahapan secara berurutan.'];
    }
}