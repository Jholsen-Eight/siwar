<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGastoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descripcion' => ['required', 'string', 'max:200'],
            'categoria'   => ['required', 'string', 'max:80'],
            'monto'       => ['required', 'numeric', 'min:0.10'],
            'fecha'       => ['required', 'date'],
        ];
    }
}