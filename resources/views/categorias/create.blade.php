@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Tarjeta principal --}}
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0">Crear Nueva Categoría</h4>
                </div>

                <div class="card-body p-4">

                    {{-- Mensaje de éxito --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                        </div>
                    @endif

                    {{-- Errores de validación --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm">
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ strtoupper($error) }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formulario --}}
                    <form action="{{ route('categorias.store') }}" method="POST" class="mt-3">
                        @csrf

                        {{-- Selección de categoría --}}
                        <div class="mb-4">
                            <label for="NOMBRE_CATEGORIA" class="form-label fw-semibold">
                                Seleccionar Categoría Predefinida
                            </label>
                            <select name="NOMBRE_CATEGORIA" id="NOMBRE_CATEGORIA" class="form-select form-select-lg shadow-sm">
                                <option value="">-- NINGUNA --</option>
                                @foreach ($opcionesDisponibles as $opcion)
                                    <option value="{{ strtoupper($opcion) }}" 
                                        {{ old('NOMBRE_CATEGORIA') == strtoupper($opcion) ? 'selected' : '' }}>
                                        {{ strtoupper($opcion) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Campo manual --}}
                        <div class="mb-4">
                            <label for="NOMBRE_CATEGORIA_MANUAL" class="form-label fw-semibold">
                                O Escribir Nueva Categoría
                            </label>
                            <input 
                                type="text" 
                                name="NOMBRE_CATEGORIA_MANUAL" 
                                id="NOMBRE_CATEGORIA_MANUAL" 
                                class="form-control form-control-lg shadow-sm" 
                                value="{{ old('NOMBRE_CATEGORIA_MANUAL') }}"
                                placeholder="Ejemplo: VINOS">
                            <small class="text-muted">
                                Si escribes aquí, se ignorará lo que selecciones arriba.
                            </small>
                        </div>

                        {{-- Botones --}}
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary me-2 px-4">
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
