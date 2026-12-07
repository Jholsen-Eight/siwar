@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Inventario de Productos</h4>
        <small class="text-muted">Artículos de librería, papelería e insumos en SIWAR</small>
    </div>
    <a href="{{ route('productos.create') }}" class="btn btn-primary">+ Nuevo Producto</a>
</div>

<form method="GET" action="{{ route('productos.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="buscar" value="{{ $buscar }}" class="form-control"
               placeholder="Buscar por código o nombre del producto...">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary" type="submit">Buscar</button>
        @if($buscar)
            <a href="{{ route('productos.index') }}" class="btn btn-link">Limpiar</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Código</th>
                    <th>Producto</th>
                    <th class="text-end">Precio Venta</th>
                    <th class="text-center">Stock</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $producto)
                    <tr>
                        <td><code>{{ $producto->codigo ?? '—' }}</code></td>
                        <td class="fw-semibold">{{ $producto->nombre }}</td>
                        <td class="text-end fw-bold">S/ {{ number_format($producto->precio_venta, 2) }}</td>
                        <td class="text-center">
                            @if($producto->stock <= 10)
                                <span class="badge bg-danger">{{ $producto->stock }} (Bajo)</span>
                            @else
                                <span class="badge bg-success">{{ $producto->stock }} unid.</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('productos.edit', $producto) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                            <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este producto del inventario?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $productos->links() }}</div>
@endsection