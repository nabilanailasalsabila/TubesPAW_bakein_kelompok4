<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;

class RejectOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('approve', $this->route('order')) ?? false;
    }

    public function rules(): array
    {
        return ['note' => ['required', 'string', 'min:5', 'max:255']];
    }

    public function messages(): array
    {
        return ['note.required' => 'Tuliskan alasan penolakan agar pelanggan tahu yang perlu diperbaiki.'];
    }
}