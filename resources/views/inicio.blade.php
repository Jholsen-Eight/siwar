@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
<h1>Panel de Control · SIWAR</h1>
<p class="fecha">{{ now()->translatedFormat('l, d \\d\\e F \\d\\e Y') }} · Copias e impresiones</p>

<div class="acciones">
    <a href="{{ route('ventas.create') }}" class="accion">
        <strong>S/ {{ number_format($ventasHoy, 2) }}</strong>
        <span>Ventas cobradas hoy (+ Nueva venta)</span>
    </a>

    <a href="{{ route('pedidos.index') }}" class="accion">
        <strong>{{ $pedidosActivos }} pedidos</strong>
        <span>En curso · Saldo por cobrar: S/ {{ number_format($saldosPendientes, 2) }}</span>
    </a>

    <a href="{{ route('productos.index') }}" class="accion">
        <strong>{{ $stockBajo }} insumos</strong>
        <span>Con stock mínimo o agotado</span>
    </a>
</div>

@if(auth()->user()->rol === 'admin')
    <div class="alert alert-light border mt-4 d-flex justify-content-between align-items-center">
        <div>
            <strong>Balance rápido de hoy:</strong>
            Ingresos mostrador S/ {{ number_format($ventasHoy, 2) }} − Egresos S/ {{ number_format($gastosHoy, 2) }}
        </div>
        <a href="{{ route('gastos.index') }}" class="btn btn-sm btn-outline-dark">Ver gastos</a>
    </div>
@endif
@endsection