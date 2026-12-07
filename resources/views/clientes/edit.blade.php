@extends('layouts.app')

@section('title', 'Editar Cliente — SIWAR')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Editar Cliente</div>
            <div class="card-body">
                <form action="{{ route('clientes.update', $cliente) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Tipo Documento *</label>
                            <select name="tipo_documento" class="form-select @error('tipo_documento') is-invalid @enderror">
                                <option value="DNI" {{ old('tipo_documento', $cliente->tipo_documento) === 'DNI' ? 'selected' : '' }}>DNI</option>
                                <option value="RUC" {{ old('tipo_documento', $cliente->tipo_documento) === 'RUC' ? 'selected' : '' }}>RUC</option>
                            </select>
                            @error('tipo_documento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Número de Documento *</label>
                            <input type="text" name="numero_documento" value="{{ old('numero_documento', $cliente->numero_documento) }}"
                                   class="form-control @error('numero_documento') is-invalid @enderror" maxlength="11" required>
                            @error('numero_documento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre Completo o Razón Social *</label>
                        <input type="text" name="nombre_razon" value="{{ old('nombre_razon', $cliente->nombre_razon) }}"
                               class="form-control @error('nombre_razon') is-invalid @enderror" required>
                        @error('nombre_razon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Teléfono / WhatsApp</label>
                            <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}"
                                   class="form-control @error('telefono') is-invalid @enderror" maxlength="15">
                            @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" name="email" value="{{ old('email', $cliente->email) }}"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection