@extends('layouts.app')

@section('title', 'Clientes — SIWAR')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Clientes</h4>
        <small class="text-muted">Registro de personas naturales (DNI) y empresas (RUC)</small>
    </div>
    <a href="{{ route('clientes.create') }}" class="btn btn-primary">+ Nuevo Cliente</a>
</div>

<form method="GET" action="{{ route('clientes.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="buscar" value="{{ $buscar }}" class="form-control"
               placeholder="Buscar por DNI, RUC o nombre/razón social...">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary" type="submit">Buscar</button>
        @if($buscar)
            <a href="{{ route('clientes.index') }}" class="btn btn-link">Limpiar</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Documento</th>
                    <th>Nombre / Razón Social</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clientes as $cliente)
                    <tr>
                        <td>
                            <span class="badge bg-secondary">{{ $cliente->tipo_documento }}</span>
                            {{ $cliente->numero_documento }}
                        </td>
                        <td class="fw-semibold">{{ $cliente->nombre_razon }}</td>
                        <td>{{ $cliente->telefono ?? '—' }}</td>
                        <td>{{ $cliente->email ?? '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-sm btn-outline-info">Historial</a>
                            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                            <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este cliente?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No se encontraron clientes.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $clientes->links() }}
</div>
@endsection