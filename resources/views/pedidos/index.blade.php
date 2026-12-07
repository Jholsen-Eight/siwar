@extends('layouts.app')

@section('titulo', 'Pedidos')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Pedidos de Trabajo</h4>
        <small class="text-muted">Control de ploteos, anillados e impresiones con adelantos y saldos</small>
    </div>
    <a href="{{ route('pedidos.create') }}" class="btn btn-primary">+ Nuevo Pedido</a>
</div>

<div class="btn-group mb-3" role="group">
    <a href="{{ route('pedidos.index') }}" class="btn btn-sm {{ !$estado ? 'btn-dark' : 'btn-outline-dark' }}">Todos</a>
    @foreach(['pendiente' => 'Pendientes', 'en_proceso' => 'En proceso', 'listo' => 'Listos', 'entregado' => 'Entregados'] as $clave => $etiqueta)
        <a href="{{ route('pedidos.index', ['estado' => $clave]) }}"
           class="btn btn-sm {{ $estado === $clave ? 'btn-dark' : 'btn-outline-dark' }}">
            {{ $etiqueta }}
        </a>
    @endforeach
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Cliente</th>
                    <th>Trabajo / Servicio</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Saldo</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pedidos as $pedido)
                    @php
                        $colores = [
                            'pendiente'  => 'bg-warning text-dark',
                            'en_proceso' => 'bg-info text-dark',
                            'listo'      => 'bg-primary',
                            'entregado'  => 'bg-success',
                            'cancelado'  => 'bg-secondary',
                        ];
                    @endphp
                    <tr>
                        <td class="fw-bold">#{{ $pedido->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $pedido->cliente->nombre_razon }}</div>
                            <small class="text-muted">{{ $pedido->cliente->telefono ?? 'Sin tel.' }}</small>
                        </td>
                        <td>
                            <div>{{ $pedido->servicio->nombre }} <strong>(x{{ $pedido->cantidad }})</strong></div>
                            @if($pedido->especificacion)
                                <small class="text-muted">{{ $pedido->especificacion }}</small>
                            @endif
                        </td>
                        <td class="text-end">S/ {{ number_format($pedido->total, 2) }}</td>
                        <td class="text-end fw-bold {{ $pedido->saldo > 0 ? 'text-danger' : 'text-success' }}">
                            S/ {{ number_format($pedido->saldo, 2) }}
                        </td>
                        <td>
                            <span class="badge {{ $colores[$pedido->estado] ?? 'bg-secondary' }}">
                                {{ ucfirst(str_replace('_', ' ', $pedido->estado)) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('pedidos.edit', $pedido) }}" class="btn btn-sm btn-outline-warning">Gestionar</a>
                            @if(auth()->user()->rol === 'admin')
                                <form action="{{ route('pedidos.destroy', $pedido) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar este pedido?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No hay pedidos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $pedidos->links() }}</div>
@endsection