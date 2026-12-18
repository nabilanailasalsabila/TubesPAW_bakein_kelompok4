<?php

namespace App\Http\Requests\Katalog;

use Illuminate\Validation\Rule;

class UpdateProductRequest extends StoreProductRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['name'] = [
            'required',
            'string',
            'min:3',
            'max:120',
            Rule::unique('products', 'name')->ignore($this->route('produk')),
        ];
        $rules['remove_image'] = ['boolean'];

        return $rules;
    }
}