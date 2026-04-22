@extends('layouts.app')

@section('title', 'Nueva Marca')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Tarjeta principal --}}
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0">Registrar Nueva Marca</h4>
                </div>

                <div class="card-body p-4">

                    {{-- Mensajes de error --}}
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
                    <form action="{{ route('marcas.store') }}" method="POST" class="mt-3">
                        @csrf

                        {{-- Campo: Nombre de Marca --}}
                        <div class="mb-4">
                            <label for="NOMBRE_MARCA" class="form-label fw-semibold">Nombre de la Marca</label>
                            <input type="text"
                                name="NOMBRE_MARCA"
                                id="NOMBRE_MARCA"
                                class="form-control form-control-lg shadow-sm @error('NOMBRE_MARCA') is-invalid @enderror"
                                value="{{ old('NOMBRE_MARCA') }}"
                                placeholder="Ejemplo: Coca-Cola, Inca-Cola, Pepsi"
                                maxlength="100"
                                required>
                            @error('NOMBRE_MARCA')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Botones --}}
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('marcas.index') }}" class="btn btn-outline-secondary me-2 px-4">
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
