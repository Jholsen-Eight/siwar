<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'          => ['required', 'string', 'max:150', Rule::unique('servicios', 'nombre')->ignore($this->route('servicio'))],
            'categoria'       => ['required', 'string', 'max:80'],
            'precio_unitario' => ['required', 'numeric', 'min:0.05'],
            'unidad_medida'   => ['required', 'string', 'max:40'],
        ];
    }
}