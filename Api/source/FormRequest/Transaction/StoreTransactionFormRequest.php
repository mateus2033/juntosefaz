<?php

namespace Source\FormRequest\Transaction;

use Source\FormRequest\FormRequest;

class StoreTransactionFormRequest extends FormRequest {

    public function rules(): array
    {
        return [
            'product_id' => 'required|integer|min:1',
            'quantity' => 'required|integer|min:1',
            'idempotency_key' => 'required|max:100'
        ];
    }

    public function aliases(): array
    {
        return [
            'product_id' => 'Product',
            'quantity' => 'Quantity',
            'idempotency_key' => 'Idempotency key',
        ];
    }
}