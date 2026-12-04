<?php

namespace Source\FormRequest;

use Rakit\Validation\Validator;

abstract class FormRequest
{
    protected array $data = [];
    protected array $errors = [];

    abstract public function rules(): array;

    public function messages(): array
    {
        return [];
    }

    public function aliases(): array
    {
        return [];
    }

    protected function onlySent(array $rules): array
    {
        return array_intersect_key($rules, $this->data);
    }

    protected function positiveInteger(string $message): \Closure
    {
        return function (mixed $value) use ($message): bool|string {
            $ok = (is_int($value) && $value >= 1)
                || (is_string($value) && preg_match('/^[1-9]\d*$/', $value) === 1);

            return $ok ?: $message;
        };
    }

    protected function text(string $message): \Closure
    {
        return fn (mixed $value): bool|string => is_string($value) ?: $message;
    }

    public function validate(array $data): bool
    {
        $this->data = $data;

        $validation = (new Validator())->make(
            $data,
            $this->rules(),
            array_merge([
                'required' => ':attribute is required',
                'integer' => ':attribute must contain only integers',
                'numeric' => ':attribute must contain only numbers',
                'in' => ':attribute has an invalid value',
                'min' => 'The :attribute field must be at least :min',
                'max' => 'The :attribute field must be at most :max',
                'regex' => 'The :attribute field has an invalid format',
                'email' => ':attribute must be a valid email',
            ], $this->messages())
        );

        $validation->setAliases($this->aliases());
        $validation->validate();

        if ($validation->fails()) {
            $this->errors = $validation->errors()->firstOfAll(':message', true);
            return false;
        }

        return true;
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
