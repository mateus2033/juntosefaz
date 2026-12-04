<?php

namespace Source\FormRequest\Auth;

use Source\FormRequest\FormRequest;

class LoginFormRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|email|max:255',
            'password' => 'required|max:255',
        ];
    }

    public function aliases(): array
    {
        return [
            'email' => 'Email', 
            'password' => 'Password'
        ];
    }
}