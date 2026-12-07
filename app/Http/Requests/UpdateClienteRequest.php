<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tipo_documento'   => ['required', 'in:DNI,RUC'],
            'numero_documento' => [
                'required',
                'digits_between:8,11',
                Rule::unique('clientes', 'numero_documento')->ignore($this->route('cliente')),
            ],
            'nombre_razon'     => ['required', 'string', 'max:150'],
            'telefono'         => ['nullable', 'string', 'max:15'],
            'email'            => ['nullable', 'email', 'max:150'],
        ];
    }
}