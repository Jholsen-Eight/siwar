@extends('layouts.app')

@section('titulo', 'Gastos')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Gastos Operativos</h4>
        <small class="text-muted">Egresos de insumos, tóner y mantenimiento · Mes actual: <strong>S/ {{ number_format($totalMes, 2) }}</strong></small>
    </div>
    <a href="{{ route('gastos.create') }}" class="btn btn-primary">+ Registrar Gasto</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Categoría</th>
                    <th>Descripción</th>
                    <th class="text-end">Monto</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($gastos as $gasto)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($gasto->fecha)->format('d/m/Y') }}</td>
                        <td><span class="badge bg-warning text-dark">{{ $gasto->categoria }}</span></td>
                        <td class="fw-semibold">{{ $gasto->descripcion }}</td>
                        <td class="text-end fw-bold text-danger">S/ {{ number_format($gasto->monto, 2) }}</td>
                        <td class="text-end">
                            <form action="{{ route('gastos.destroy', $gasto) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este gasto?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No hay gastos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $gastos->links() }}</div>
@endsection