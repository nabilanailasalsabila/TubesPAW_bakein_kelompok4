<?php

namespace App\Http\Requests\Pesanan;

class UpdateOrderRequest extends StoreOrderRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('order')) ?? false;
    }

    public function rules(): array
    {
        return parent::rules() + ['remove_reference' => ['boolean']];
    }
}