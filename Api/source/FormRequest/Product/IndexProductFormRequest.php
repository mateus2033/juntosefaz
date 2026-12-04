<?php

namespace Source\FormRequest\Product;

use Source\FormRequest\FormRequest;

class IndexProductFormRequest extends FormRequest {

    public function rules(): array
    {
        return [
            'page' => 'integer|min:1',
            'per_page' => 'integer|min:1|max:100',
            'search' => [$this->text('Search must be a text'), 'max:150'],
        ];
    }

    public function aliases(): array
    {
        return [
            'page' => 'Page',
            'per_page' => 'Itens per page',
            'search' => 'Search',
        ];
    }
}