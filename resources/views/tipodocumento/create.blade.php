@extends('layouts.app')

@section('title', 'Nuevo Tipo de Documento')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Tarjeta principal --}}
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0">Registrar Nuevo Tipo de Documento</h4>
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
                    <form action="{{ route('tipodocumento.store') }}" method="POST" class="mt-3">
                        @csrf

                        {{-- Campo: Tipo de Documento --}}
                        <div class="mb-4">
                            <label for="TIPO" class="form-label fw-semibold">Tipo de Documento</label>
                            <input type="text"
                                name="TIPO"
                                id="TIPO"
                                class="form-control form-control-lg shadow-sm @error('TIPO') is-invalid @enderror"
                                value="{{ old('TIPO') }}"
                                placeholder="Ejemplo: Factura, Boleta, Guía de Remisión"
                                maxlength="50"
                                required>
                            @error('TIPO')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Botones --}}
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('tipodocumento.index') }}" class="btn btn-outline-secondary me-2 px-4">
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
