@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Tarjeta principal --}}
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-warning text-white text-center rounded-top-4">
                    <h4 class="mb-0">
                        <i class="fas fa-user-edit me-2"></i> Editar Cliente
                    </h4>
                </div>

                <div class="card-body p-4">

                    {{-- Errores --}}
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

                    {{-- FORMULARIO --}}
                    <form action="{{ route('clientes.update', $cliente->ID_CLIENTE) }}" method="POST" class="mt-3">
                        @csrf
                        @method('PUT')

                        {{-- Tipo Documento --}}
                        <div class="mb-3">
                            <label for="TIPO_DOCUMENTO" class="form-label fw-semibold">Tipo de Documento</label>
                            <select name="TIPO_DOCUMENTO" id="TIPO_DOCUMENTO" class="form-select shadow-sm" required>
                                <option value="">Seleccione...</option>
                                <option value="DNI" {{ $cliente->TIPO_DOCUMENTO === 'DNI' ? 'selected' : '' }}>DNI</option>
                                <option value="Carnet de Extranjería" {{ $cliente->TIPO_DOCUMENTO === 'Carnet de Extranjería' ? 'selected' : '' }}>Carnet de Extranjería</option>
                                <option value="Pasaporte" {{ $cliente->TIPO_DOCUMENTO === 'Pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                            </select>
                        </div>

                        {{-- Número documento --}}
                        <div class="mb-3">
                            <label for="DNI" class="form-label fw-semibold">Número de Documento</label>
                            <input 
                                type="text" 
                                name="DNI" 
                                id="DNI"
                                class="form-control form-control-lg shadow-sm"
                                value="{{ $cliente->DNI }}"
                                required
                            >
                            <small class="text-muted" id="dni-help"></small>
                        </div>

                        {{-- NOMBRES --}}
                        <div class="mb-3">
                            <label for="NOMBRES" class="form-label fw-semibold">Nombres</label>
                            <input 
                                type="text" 
                                name="NOMBRES" 
                                id="NOMBRES" 
                                class="form-control form-control-lg shadow-sm"
                                value="{{ $cliente->NOMBRES }}"
                                required
                            >
                        </div>

                        {{-- APELLIDOS --}}
                        <div class="mb-3">
                            <label for="APELLIDOS" class="form-label fw-semibold">Apellidos</label>
                            <input 
                                type="text" 
                                name="APELLIDOS" 
                                id="APELLIDOS" 
                                class="form-control form-control-lg shadow-sm"
                                value="{{ $cliente->APELLIDOS }}"
                                required
                            >
                        </div>

                        {{-- TELEFONO --}}
                        <div class="mb-3">
                            <label for="TELEFONO" class="form-label fw-semibold">Teléfono</label>
                            <input 
                                type="text" 
                                name="TELEFONO" 
                                id="TELEFONO"
                                class="form-control form-control-lg shadow-sm"
                                value="{{ $cliente->TELEFONO }}"
                            >
                        </div>

                        {{-- DIRECCION --}}
                        <div class="mb-3">
                            <label for="DIRECCION" class="form-label fw-semibold">Dirección</label>
                            <textarea 
                                name="DIRECCION" 
                                id="DIRECCION" 
                                class="form-control form-control-lg shadow-sm"
                                rows="3"
                            >{{ $cliente->DIRECCION }}</textarea>
                        </div>

                        {{-- CORREO --}}
                        <div class="mb-4">
                            <label for="CORREO" class="form-label fw-semibold">Correo Electrónico</label>
                            <input 
                                type="email" 
                                name="CORREO" 
                                id="CORREO" 
                                class="form-control form-control-lg shadow-sm"
                                value="{{ $cliente->CORREO }}"
                            >
                        </div>

                        {{-- BOTONES --}}
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary me-2 px-4">
                                <i class="fas fa-times me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning text-white px-4">
                                <i class="fas fa-save me-1"></i> Actualizar
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- Script para longitudes dinámicas --}}
<script>
    const tipoDocumento = document.getElementById('TIPO_DOCUMENTO');
    const dniInput = document.getElementById('DNI');
    const dniHelp = document.getElementById('dni-help');

    function actualizarLongitud() {
        const tipo = tipoDocumento.value;

        if (tipo === 'DNI') {
            dniInput.maxLength = 8;
            dniHelp.textContent = 'Debe contener 8 dígitos para DNI.';
        } else if (tipo === 'Carnet de Extranjería') {
            dniInput.maxLength = 10;
            dniHelp.textContent = 'Hasta 10 caracteres permitidos.';
        } else if (tipo === 'Pasaporte') {
            dniInput.maxLength = 15;
            dniHelp.textContent = 'Hasta 15 caracteres permitidos.';
        }
    }

    tipoDocumento.addEventListener('change', actualizarLongitud);
    window.addEventListener('DOMContentLoaded', actualizarLongitud);
</script>

<link rel="stylesheet" 
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
