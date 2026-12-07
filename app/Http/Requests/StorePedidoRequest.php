<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePedidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id'    => ['required', 'exists:clientes,id'],
            'servicio_id'   => ['required', 'exists:servicios,id'],
            'cantidad'      => ['required', 'integer', 'min:1'],
            'adelanto'      => ['nullable', 'numeric', 'min:0'],
            'fecha_entrega' => ['nullable', 'date'],
            'especificacion'=> ['nullable', 'string', 'max:500'],
        ];
    }
}