<?php

namespace Source\FormRequest\Product;

use Source\FormRequest\FormRequest;

class StoreProductFormRequest extends FormRequest {

    public function rules(): array
    {
        return [
            'name' => 'required|min:2|max:150',
            'price' => 'required|numeric|min:0'
        ];
    }

    public function aliases(): array
    {
        return [
            'name' => 'Name',
            'price' => 'Price',
        ];
    }
}