@extends('layouts.app')

@section('title', 'Registrar Nuevo Detalle de Venta')

@section('content')
<div class="detalleventas-create-container min-vh-100 py-5 d-flex flex-column align-items-center justify-content-center">
    <div class="col-md-8">
        {{-- Tarjeta principal --}}
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-gradient-primary text-white text-center rounded-top-4 py-3">
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-cart-plus me-2"></i> Registrar Nuevo Detalle de Venta
                </h4>
            </div>

            <div class="card-body p-4">
                {{-- Errores de validación --}}
                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm">
                        <strong>Por favor corrige los siguientes errores:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Formulario --}}
                <form action="{{ route('detalleventas.store') }}" method="POST" class="mt-3">
                    @csrf

                    {{-- Campo: Venta --}}
                    <div class="mb-4">
                        <label for="ID_VENTA" class="form-label fw-semibold">Venta</label>
                        <select name="ID_VENTA" id="ID_VENTA"
                            class="form-select shadow-sm @error('ID_VENTA') is-invalid @enderror" required>
                            <option value="">Seleccione una venta</option>
                            @foreach($ventas as $venta)
                                <option value="{{ $venta->ID_VENTA }}" {{ old('ID_VENTA') == $venta->ID_VENTA ? 'selected' : '' }}>
                                    Venta #{{ $venta->ID_VENTA }} — {{ $venta->NOMBRES_CLIENTE }} {{ $venta->APELLIDOS_CLIENTE }} ({{ \Carbon\Carbon::parse($venta->FECHA_VENTA)->format('d/m/Y H:i') }})
                                </option>
                            @endforeach
                        </select>
                        @error('ID_VENTA')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Campo: Producto --}}
                    <div class="mb-4">
                        <label for="ID_PRODUCTO" class="form-label fw-semibold">Producto</label>
                        <select name="ID_PRODUCTO" id="ID_PRODUCTO"
                            class="form-select shadow-sm @error('ID_PRODUCTO') is-invalid @enderror" required>
                            <option value="">Seleccione un producto</option>
                            @foreach($productos as $producto)
                                <option value="{{ $producto->ID_PRODUCTO }}" {{ old('ID_PRODUCTO') == $producto->ID_PRODUCTO ? 'selected' : '' }}>
                                    {{ $producto->NOMBRE_PRODUCTO }}
                                </option>
                            @endforeach
                        </select>
                        @error('ID_PRODUCTO')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Cantidad y Precio --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="CANTIDAD" class="form-label fw-semibold">Cantidad</label>
                            <input type="number" name="CANTIDAD" id="CANTIDAD"
                                class="form-control shadow-sm @error('CANTIDAD') is-invalid @enderror"
                                value="{{ old('CANTIDAD') }}" min="1" required>
                            @error('CANTIDAD')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="PRECIO_UNITARIO" class="form-label fw-semibold">Precio Unitario (S/)</label>
                            <input type="number" name="PRECIO_UNITARIO" id="PRECIO_UNITARIO"
                                class="form-control shadow-sm @error('PRECIO_UNITARIO') is-invalid @enderror"
                                value="{{ old('PRECIO_UNITARIO') }}" step="0.01" min="0" required>
                            @error('PRECIO_UNITARIO')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Botones --}}
                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('detalleventas.index') }}" class="btn btn-outline-secondary me-2 px-4">
                            <i class="fas fa-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Estilos personalizados -->
<style>
    .detalleventas-create-container {
        background: linear-gradient(-45deg, #00b09b, #96c93d, #2193b0, #6dd5ed);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
    }

    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .card-header {
        background: linear-gradient(90deg, #007bff, #00c6ff);
    }

    .btn {
        transition: transform 0.2s ease-in-out;
    }

    .btn:hover {
        transform: scale(1.05);
    }

    .form-select, .form-control {
        border-radius: 10px;
    }
</style>

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
