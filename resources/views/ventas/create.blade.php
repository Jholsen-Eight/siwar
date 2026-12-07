@extends('layouts.app')

@section('titulo', 'Nueva Venta')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Registrar Venta Rápida</div>
            <div class="card-body">
                <form action="{{ route('ventas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Producto de Inventario (Opcional — descuenta stock)</label>
                        <select name="producto_id" id="producto_id" class="form-select">
                            <option value="" data-precio="0" data-nombre="">-- Venta libre de copias / impresiones --</option>
                            @foreach($productos as $prod)
                                <option value="{{ $prod->id }}" data-precio="{{ $prod->precio_venta }}" data-nombre="{{ $prod->nombre }}">
                                    {{ $prod->nombre }} (S/ {{ number_format($prod->precio_venta, 2) }} · Stock: {{ $prod->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Concepto de la Venta *</label>
                        <input type="text" name="concepto" id="concepto" value="{{ old('concepto') }}"
                               placeholder="Ej. 15 copias B/N A4 + 1 fólder manila"
                               class="form-control @error('concepto') is-invalid @enderror" required>
                        @error('concepto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Cantidad *</label>
                            <input type="number" min="1" name="cantidad" id="cantidad" value="{{ old('cantidad', 1) }}"
                                   class="form-control @error('cantidad') is-invalid @enderror" required>
                            @error('cantidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Total Cobrado (S/) *</label>
                            <input type="number" step="0.10" min="0.10" name="total" id="total" value="{{ old('total') }}"
                                   class="form-control fw-bold @error('total') is-invalid @enderror" required>
                            @error('total') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Método de Pago *</label>
                            <select name="metodo_pago" class="form-select" required>
                                <option value="efectivo">Efectivo</option>
                                <option value="yape">Yape</option>
                                <option value="plin">Plin</option>
                                <option value="transferencia">Transferencia</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cliente (Opcional)</label>
                        <select name="cliente_id" class="form-select">
                            <option value="">Cliente General / Mostrador</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}">{{ $cliente->numero_documento }} — {{ $cliente->nombre_razon }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('ventas.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Cobrar Venta</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const selProd  = document.getElementById('producto_id');
    const inpCant  = document.getElementById('cantidad');
    const inpConc  = document.getElementById('concepto');
    const inpTotal = document.getElementById('total');

    function actualizarVenta() {
        const opt    = selProd.selectedOptions[0];
        const precio = parseFloat(opt?.dataset.precio || 0);
        const nombre = opt?.dataset.nombre || '';
        const cant   = parseInt(inpCant.value || 1, 10);

        if (nombre) {
            inpConc.value  = `${cant}x ${nombre}`;
            inpTotal.value = (precio * cant).toFixed(2);
        }
    }

    selProd.addEventListener('change', actualizarVenta);
    inpCant.addEventListener('input', actualizarVenta);
</script>
@endsection