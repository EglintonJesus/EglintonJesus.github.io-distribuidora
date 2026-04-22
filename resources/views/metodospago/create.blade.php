@extends('layouts.app')

@section('title', 'Crear Nuevo Método de Pago')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Tarjeta principal --}}
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0">Crear Nuevo Método de Pago</h4>
                </div>

                <div class="card-body p-4">

                    {{-- Mensaje de éxito --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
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
                    <form action="{{ route('metodospago.store') }}" method="POST" class="mt-3">
                        @csrf

                        {{-- Campo: Tipo de Pago --}}
                        <div class="mb-4">
                            <label for="TIPO_PAGO" class="form-label fw-semibold">Tipo de Pago</label>
                            <input type="text" name="TIPO_PAGO" id="TIPO_PAGO"
                                class="form-control form-control-lg shadow-sm @error('TIPO_PAGO') is-invalid @enderror"
                                value="{{ old('TIPO_PAGO') }}" placeholder="Ejemplo: Tarjeta de Crédito" required>
                            @error('TIPO_PAGO')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Botones --}}
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('metodospago.index') }}" class="btn btn-outline-secondary me-2 px-4">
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
