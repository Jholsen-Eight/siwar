@extends('layouts.app')

@section('titulo', 'Servicios')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Tarifario de Servicios</h4>
        <small class="text-muted">Precios por hoja, página, juego o plano en SIWAR</small>
    </div>
    <a href="{{ route('servicios.create') }}" class="btn btn-primary">+ Nuevo Servicio</a>
</div>

<form method="GET" action="{{ route('servicios.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="buscar" value="{{ $buscar }}" class="form-control"
               placeholder="Buscar por servicio o categoría (ej. Ploteos, Color)...">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary" type="submit">Buscar</button>
        @if($buscar)
            <a href="{{ route('servicios.index') }}" class="btn btn-link">Limpiar</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Categoría</th>
                    <th>Servicio</th>
                    <th>Unidad</th>
                    <th class="text-end">Precio Unitario</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($servicios as $servicio)
                    <tr>
                        <td><span class="badge bg-info text-dark">{{ $servicio->categoria }}</span></td>
                        <td class="fw-semibold">{{ $servicio->nombre }}</td>
                        <td>{{ $servicio->unidad_medida }}</td>
                        <td class="text-end fw-bold">S/ {{ number_format($servicio->precio_unitario, 2) }}</td>
                        <td class="text-end">
                            <a href="{{ route('servicios.edit', $servicio) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                            <form action="{{ route('servicios.destroy', $servicio) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este servicio del tarifario?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No hay servicios registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $servicios->links() }}</div>
@endsection