@extends('layouts.app')

@section('titulo', 'Nuevo Pedido')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Registrar Pedido en Mostrador</div>
            <div class="card-body">
                <form action="{{ route('pedidos.store') }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Cliente *</label>
                            <select name="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror" required>
                                <option value="">Seleccione cliente...</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                        {{ $cliente->numero_documento }} — {{ $cliente->nombre_razon }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cliente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Servicio *</label>
                            <select name="servicio_id" id="servicio_id" class="form-select @error('servicio_id') is-invalid @enderror" required>
                                <option value="" data-precio="0">Seleccione servicio...</option>
                                @foreach($servicios as $servicio)
                                    <option value="{{ $servicio->id }}" data-precio="{{ $servicio->precio_unitario }}"
                                            {{ old('servicio_id') == $servicio->id ? 'selected' : '' }}>
                                        {{ $servicio->nombre }} (S/ {{ number_format($servicio->precio_unitario, 2) }} / {{ $servicio->unidad_medida }})
                                    </option>
                                @endforeach
                            </select>
                            @error('servicio_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Cantidad *</label>
                            <input type="number" min="1" name="cantidad" id="cantidad" value="{{ old('cantidad', 1) }}"
                                   class="form-control @error('cantidad') is-invalid @enderror" required>
                            @error('cantidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Total Calculado (S/)</label>
                            <input type="text" id="total_preview" class="form-control bg-light fw-bold" value="0.00" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Adelanto / A cuenta (S/)</label>
                            <input type="number" step="0.10" min="0" name="adelanto" value="{{ old('adelanto', 0) }}"
                                   class="form-control @error('adelanto') is-invalid @enderror">
                            @error('adelanto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Fecha de Entrega</label>
                            <input type="date" name="fecha_entrega" value="{{ old('fecha_entrega') }}" class="form-control">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Especificaciones del trabajo</label>
                            <input type="text" name="especificacion" value="{{ old('especificacion') }}"
                                   placeholder="Ej. Espiral negro, mica transparente, papel 90g..." class="form-control">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Registrar Pedido</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const selServicio = document.getElementById('servicio_id');
    const inpCantidad = document.getElementById('cantidad');
    const outTotal    = document.getElementById('total_preview');

    function calcularTotal() {
        const precio   = parseFloat(selServicio.selectedOptions[0]?.dataset.precio || 0);
        const cantidad = parseInt(inpCantidad.value || 0, 10);
        outTotal.value = (precio * cantidad).toFixed(2);
    }

    selServicio.addEventListener('change', calcularTotal);
    inpCantidad.addEventListener('input', calcularTotal);
    calcularTotal();
</script>
@endsection