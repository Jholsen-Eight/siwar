@extends('layouts.app')

@section('title', 'Historial del Cliente — SIWAR')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">{{ $cliente->nombre_razon }}</h4>
        <small class="text-muted">{{ $cliente->tipo_documento }}: {{ $cliente->numero_documento }} | Tel: {{ $cliente->telefono ?? '—' }}</small>
    </div>
    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">← Volver</a>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Pedidos de Impresión / Copiado ({{ $cliente->pedidos->count() }})</div>
            <div class="card-body">
                @forelse($cliente->pedidos as $pedido)
                    <div class="border-bottom pb-2 mb-2">
                        <div class="fw-semibold">{{ $pedido->servicio->nombre }} (x{{ $pedido->cantidad }})</div>
                        <small class="text-muted">Total: S/ {{ number_format($pedido->total, 2) }} | Saldo: S/ {{ number_format($pedido->saldo, 2) }} — Estado: {{ $pedido->estado }}</small>
                    </div>
                @empty
                    <p class="text-muted mb-0">Sin pedidos registrados.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Compras Directas ({{ $cliente->ventas->count() }})</div>
            <div class="card-body">
                @forelse($cliente->ventas as $venta)
                    <div class="border-bottom pb-2 mb-2">
                        <div class="fw-semibold">{{ $venta->concepto }}</div>
                        <small class="text-muted">S/ {{ number_format($venta->total, 2) }} ({{ ucfirst($venta->metodo_pago) }})</small>
                    </div>
                @empty
                    <p class="text-muted mb-0">Sin compras directas registradas.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection