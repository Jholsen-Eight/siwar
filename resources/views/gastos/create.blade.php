@extends('layouts.app')

@section('titulo', 'Nuevo Gasto')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Registrar Gasto Operativo</div>
            <div class="card-body">
                <form action="{{ route('gastos.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Categoría *</label>
                        <select name="categoria" class="form-select" required>
                            @foreach(['Papelería / Bond', 'Tóner y Tintas', 'Insumos Anillado', 'Mantenimiento Equipos', 'Servicios (Luz/Internet)', 'Otros'] as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción *</label>
                        <input type="text" name="descripcion" value="{{ old('descripcion') }}"
                               placeholder="Ej. Compra de 2 cajas papel bond A4 75g"
                               class="form-control @error('descripcion') is-invalid @enderror" required>
                        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Monto (S/) *</label>
                            <input type="number" step="0.10" min="0.10" name="monto" value="{{ old('monto') }}"
                                   class="form-control @error('monto') is-invalid @enderror" required>
                            @error('monto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha *</label>
                            <input type="date" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}"
                                   class="form-control" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('gastos.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar Gasto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection