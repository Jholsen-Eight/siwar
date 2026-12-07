<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id'  => ['nullable', 'exists:clientes,id'],
            'producto_id' => ['nullable', 'exists:productos,id'],
            'concepto'    => ['required', 'string', 'max:200'],
            'cantidad'    => ['required', 'integer', 'min:1'],
            'total'       => ['required', 'numeric', 'min:0.10'],
            'metodo_pago' => ['required', 'in:efectivo,yape,plin,transferencia'],
        ];
    }
}