@extends('layouts.app')

@section('titulo', 'Editar Servicio')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Editar Tarifa de Servicio</div>
            <div class="card-body">
                <form action="{{ route('servicios.update', $servicio) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Categoría *</label>
                        <select name="categoria" class="form-select @error('categoria') is-invalid @enderror" required>
                            @foreach(['Fotocopias', 'Impresiones', 'Escaneos', 'Anillados', 'Tipeos', 'Ploteos', 'Otros'] as $cat)
                                <option value="{{ $cat }}" {{ old('categoria', $servicio->categoria) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre del Servicio *</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $servicio->nombre) }}"
                               class="form-control @error('nombre') is-invalid @enderror" required>
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Unidad de Medida *</label>
                            <input type="text" name="unidad_medida" value="{{ old('unidad_medida', $servicio->unidad_medida) }}"
                                   class="form-control @error('unidad_medida') is-invalid @enderror" required>
                            @error('unidad_medida') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Precio Unitario (S/) *</label>
                            <input type="number" step="0.01" min="0.05" name="precio_unitario" value="{{ old('precio_unitario', $servicio->precio_unitario) }}"
                                   class="form-control @error('precio_unitario') is-invalid @enderror" required>
                            @error('precio_unitario') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('servicios.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Tarifa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection