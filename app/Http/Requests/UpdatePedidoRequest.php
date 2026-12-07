<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePedidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'estado'   => ['required', 'in:pendiente,en_proceso,listo,entregado,cancelado'],
            'adelanto' => ['required', 'numeric', 'min:0'],
        ];
    }
}