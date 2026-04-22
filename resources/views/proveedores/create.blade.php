@extends('layouts.app')

@section('title', 'Nuevo Proveedor')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Tarjeta principal --}}
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0">Registrar Nuevo Proveedor</h4>
                </div>

                <div class="card-body p-4">

                    {{-- Errores de validación --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mt-2 mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ strtoupper($error) }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formulario --}}
                    <form action="{{ route('proveedores.store') }}" method="POST" class="mt-3">
                        @csrf

                        {{-- Campo: Nombre del Proveedor --}}
                        <div class="mb-4">
                            <label for="NOMBRE_PROVEEDOR" class="form-label fw-semibold">Nombre del Proveedor</label>
                            <input type="text"
                                name="NOMBRE_PROVEEDOR"
                                id="NOMBRE_PROVEEDOR"
                                class="form-control form-control-lg shadow-sm @error('NOMBRE_PROVEEDOR') is-invalid @enderror"
                                value="{{ old('NOMBRE_PROVEEDOR') }}"
                                placeholder="Ejemplo: Distribuidora Lima SAC"
                                required>
                            @error('NOMBRE_PROVEEDOR')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Campo: Teléfono --}}
                        <div class="mb-4">
                            <label for="TELEFONO" class="form-label fw-semibold">Teléfono</label>
                            <input type="text"
                                name="TELEFONO"
                                id="TELEFONO"
                                class="form-control form-control-lg shadow-sm @error('TELEFONO') is-invalid @enderror"
                                value="{{ old('TELEFONO') }}"
                                placeholder="Ejemplo: 987654321">
                            @error('TELEFONO')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Campo: Dirección --}}
                        <div class="mb-4">
                            <label for="DIRECCION" class="form-label fw-semibold">Dirección</label>
                            <textarea name="DIRECCION"
                                id="DIRECCION"
                                rows="3"
                                class="form-control form-control-lg shadow-sm @error('DIRECCION') is-invalid @enderror"
                                placeholder="Ejemplo: Av. Arequipa 1234, Lima">{{ old('DIRECCION') }}</textarea>
                            @error('DIRECCION')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Botones --}}
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('proveedores.index') }}" class="btn btn-outline-secondary me-2 px-4">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save"></i> Guardar
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
