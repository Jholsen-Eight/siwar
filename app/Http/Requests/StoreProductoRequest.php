<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo'       => ['nullable', 'string', 'max:40', 'unique:productos,codigo'],
            'nombre'       => ['required', 'string', 'max:150'],
            'precio_venta' => ['required', 'numeric', 'min:0.10'],
            'stock'        => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
        ];
    }
}