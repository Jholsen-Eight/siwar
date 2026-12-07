@extends('layouts.app')

@section('titulo', 'Ventas')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Ventas de Mostrador</h4>
        <small class="text-muted">Cobros al instante · Hoy: <strong>S/ {{ number_format($totalHoy, 2) }}</strong></small>
    </div>
    <a href="{{ route('ventas.create') }}" class="btn btn-primary">+ Registrar Venta</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fecha / Hora</th>
                    <th>Concepto</th>
                    <th>Cliente</th>
                    <th>Método</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ventas as $venta)
                    <tr>
                        <td class="small text-muted">{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                        <td class="fw-semibold">{{ $venta->concepto }}</td>
                        <td>{{ $venta->cliente->nombre_razon ?? 'Mostrador' }}</td>
                        <td><span class="badge bg-secondary text-uppercase">{{ $venta->metodo_pago }}</span></td>
                        <td class="text-end fw-bold text-success">S/ {{ number_format($venta->total, 2) }}</td>
                        <td class="text-end">
                            @if(auth()->user()->rol === 'admin')
                                <form action="{{ route('ventas.destroy', $venta) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Anular esta venta?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Anular</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Aún no hay ventas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $ventas->links() }}</div>
@endsection