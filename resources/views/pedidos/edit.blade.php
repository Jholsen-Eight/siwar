@extends('layouts.app')

@section('titulo', 'Gestionar Pedido')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Gestionar Pedido #{{ $pedido->id }}</div>
            <div class="card-body">
                <div class="mb-3 p-3 bg-light rounded">
                    <div><strong>Cliente:</strong> {{ $pedido->cliente->nombre_razon }}</div>
                    <div><strong>Trabajo:</strong> {{ $pedido->servicio->nombre }} (x{{ $pedido->cantidad }})</div>
                    <div><strong>Total a cobrar:</strong> S/ {{ number_format($pedido->total, 2) }}</div>
                </div>

                <form action="{{ route('pedidos.update', $pedido) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Estado del Trabajo *</label>
                        <select name="estado" class="form-select" required>
                            @foreach(['pendiente' => 'Pendiente', 'en_proceso' => 'En proceso', 'listo' => 'Listo para recoger', 'entregado' => 'Entregado (salda deuda)', 'cancelado' => 'Cancelado'] as $clave => $etiqueta)
                                <option value="{{ $clave }}" {{ $pedido->estado === $clave ? 'selected' : '' }}>
                                    {{ $etiqueta }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Monto Pagado / Adelanto Acumulado (S/) *</label>
                        <input type="number" step="0.10" min="0" max="{{ $pedido->total }}" name="adelanto"
                               value="{{ old('adelanto', $pedido->adelanto) }}" class="form-control" required>
                        <small class="text-muted">Al marcar como <strong>Entregado</strong>, el saldo pendiente se liquidará automáticamente.</small>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Volver</a>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection