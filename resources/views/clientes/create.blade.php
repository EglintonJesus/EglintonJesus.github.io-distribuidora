@extends('layouts.app')

@section('title', 'Agregar Nuevo Cliente')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Tarjeta principal --}}
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0">
                        <i class="fas fa-user-plus me-2"></i> Agregar Nuevo Cliente
                    </h4>
                </div>

                <div class="card-body p-4">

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
                    <form action="{{ route('clientes.store') }}" method="POST" class="mt-3">
                        @csrf

                        {{-- Tipo de Documento --}}
                        <div class="mb-3">
                            <label for="TIPO_DOCUMENTO" class="form-label fw-semibold">Tipo de Documento</label>
                            <select name="TIPO_DOCUMENTO" id="TIPO_DOCUMENTO" class="form-select shadow-sm" required>
                                <option value="">Seleccione...</option>
                                <option value="DNI" {{ old('TIPO_DOCUMENTO') == 'DNI' ? 'selected' : '' }}>DNI</option>
                                <option value="Carnet de Extranjería" {{ old('TIPO_DOCUMENTO') == 'Carnet de Extranjería' ? 'selected' : '' }}>Carnet de Extranjería</option>
                                <option value="Pasaporte" {{ old('TIPO_DOCUMENTO') == 'Pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                            </select>
                        </div>

                        {{-- Número de Documento --}}
                        <div class="mb-3">
                            <label for="DNI" class="form-label fw-semibold">Número de Documento</label>
                            <input 
                                type="text" 
                                name="DNI" 
                                id="DNI" 
                                class="form-control form-control-lg shadow-sm" 
                                maxlength="8"
                                required
                                value="{{ old('DNI') }}"
                                placeholder="Ejemplo: 12345678">
                            <small class="text-muted" id="dni-help">Debe contener 8 dígitos para DNI.</small>
                        </div>

                        {{-- Nombres --}}
                        <div class="mb-3">
                            <label for="NOMBRES" class="form-label fw-semibold">Nombres</label>
                            <input 
                                type="text" 
                                name="NOMBRES" 
                                id="NOMBRES" 
                                class="form-control form-control-lg shadow-sm" 
                                required 
                                value="{{ old('NOMBRES') }}"
                                placeholder="Ejemplo: Juan">
                        </div>

                        {{-- Apellidos --}}
                        <div class="mb-3">
                            <label for="APELLIDOS" class="form-label fw-semibold">Apellidos</label>
                            <input 
                                type="text" 
                                name="APELLIDOS" 
                                id="APELLIDOS" 
                                class="form-control form-control-lg shadow-sm" 
                                required 
                                value="{{ old('APELLIDOS') }}"
                                placeholder="Ejemplo: Pérez Ramírez">
                        </div>

                        {{-- Teléfono --}}
                        <div class="mb-3">
                            <label for="TELEFONO" class="form-label fw-semibold">Teléfono</label>
                            <input 
                                type="text" 
                                name="TELEFONO" 
                                id="TELEFONO" 
                                class="form-control form-control-lg shadow-sm" 
                                value="{{ old('TELEFONO') }}"
                                placeholder="Ejemplo: 987654321">
                        </div>

                        {{-- Dirección --}}
                        <div class="mb-3">
                            <label for="DIRECCION" class="form-label fw-semibold">Dirección</label>
                            <textarea 
                                name="DIRECCION" 
                                id="DIRECCION" 
                                class="form-control form-control-lg shadow-sm" 
                                rows="3"
                                placeholder="Ejemplo: Av. Los Olivos 123, Lima">{{ old('DIRECCION') }}</textarea>
                        </div>

                        {{-- Correo --}}
                        <div class="mb-4">
                            <label for="CORREO" class="form-label fw-semibold">Correo Electrónico</label>
                            <input 
                                type="email" 
                                name="CORREO" 
                                id="CORREO" 
                                class="form-control form-control-lg shadow-sm" 
                                value="{{ old('CORREO') }}"
                                placeholder="Ejemplo: cliente@correo.com">
                        </div>

                        {{-- Botones --}}
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary me-2 px-4">
                                <i">Cancelar</i>
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i>Guardar</i>
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- Script para longitud dinámica del documento --}}
<script>
    const tipoDocumento = document.getElementById('TIPO_DOCUMENTO');
    const dniInput = document.getElementById('DNI');
    const dniHelp = document.getElementById('dni-help');

    function actualizarLongitud() {
        const tipo = tipoDocumento.value;

        if (tipo === 'DNI') {
            dniInput.maxLength = 8;
            dniInput.placeholder = 'Ejemplo: 12345678';
            dniHelp.textContent = 'Debe contener 8 dígitos para DNI.';
        } else if (tipo === 'Carnet de Extranjería') {
            dniInput.maxLength = 10;
            dniInput.placeholder = 'Ejemplo: CE12345678';
            dniHelp.textContent = 'Debe contener hasta 10 dígitos para Carnet de Extranjería.';
        } else if (tipo === 'Pasaporte') {
            dniInput.maxLength = 15;
            dniInput.placeholder = 'Ejemplo: PA1234567890123';
            dniHelp.textContent = 'Debe contener hasta 15 dígitos para Pasaporte.';
        } else {
            dniInput.maxLength = 8;
            dniInput.placeholder = 'Ingrese número de documento';
            dniHelp.textContent = '';
        }
    }

    // Ejecutar al cargar y al cambiar el tipo
    tipoDocumento.addEventListener('change', actualizarLongitud);
    window.addEventListener('DOMContentLoaded', actualizarLongitud);
</script>

{{-- FontAwesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
