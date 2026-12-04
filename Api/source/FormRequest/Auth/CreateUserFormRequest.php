<?php

namespace Source\FormRequest\Auth;

use Source\FormRequest\FormRequest;

class CreateUserFormRequest extends FormRequest {

    public function rules(): array
    {
        return [
            'name' => 'required|min:2|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|min:8|max:255',
        ];
    }

    public function aliases(): array
    {
        return [
            'name' => 'Name', 
            'email' => 'E-mail', 
            'password' => 'Password'
        ];
    }
}