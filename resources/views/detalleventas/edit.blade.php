@extends('layouts.app')

@section('title', 'Editar Detalle de Venta')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Tarjeta principal --}}
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0">
                        Editar Detalle de Venta N° {{ $detalleventa->ID_DETALLE }}
                    </h4>
                </div>

                <div class="card-body p-4">

                    {{-- Mostrar errores de validación --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3 shadow-sm">
                            <strong>Se encontraron errores:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ strtoupper($error) }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formulario de edición --}}
                    <form action="{{ route('detalleventas.update', $detalleventa->ID_DETALLE) }}" method="POST" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        {{-- Campo: Venta --}}
                        <div class="mb-4">
                            <label for="ID_VENTA" class="form-label fw-semibold">Venta</label>
                            <select name="ID_VENTA" id="ID_VENTA"
                                class="form-select form-select-lg shadow-sm @error('ID_VENTA') is-invalid @enderror"
                                required>
                                <option value="">Seleccione una venta</option>
                                @foreach($ventas as $venta)
                                    <option value="{{ $venta->ID_VENTA }}"
                                        {{ old('ID_VENTA', $detalleventa->ID_VENTA) == $venta->ID_VENTA ? 'selected' : '' }}>
                                        Venta #{{ $venta->ID_VENTA }} — {{ \Carbon\Carbon::parse($venta->FECHA_VENTA)->format('d/m/Y') }}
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
                                class="form-select form-select-lg shadow-sm @error('ID_PRODUCTO') is-invalid @enderror"
                                required>
                                <option value="">Seleccione un producto</option>
                                @foreach($productos as $producto)
                                    <option value="{{ $producto->ID_PRODUCTO }}"
                                        {{ old('ID_PRODUCTO', $detalleventa->ID_PRODUCTO) == $producto->ID_PRODUCTO ? 'selected' : '' }}>
                                        {{ $producto->NOMBRE_PRODUCTO }}
                                    </option>
                                @endforeach
                            </select>
                            @error('ID_PRODUCTO')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Campo: Cantidad --}}
                        <div class="mb-4">
                            <label for="CANTIDAD" class="form-label fw-semibold">Cantidad</label>
                            <input type="number"
                                id="CANTIDAD"
                                name="CANTIDAD"
                                class="form-control form-control-lg shadow-sm @error('CANTIDAD') is-invalid @enderror"
                                value="{{ old('CANTIDAD', $detalleventa->CANTIDAD) }}"
                                min="1"
                                required>
                            @error('CANTIDAD')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Campo: Precio Unitario --}}
                        <div class="mb-4">
                            <label for="PRECIO_UNITARIO" class="form-label fw-semibold">Precio Unitario (S/)</label>
                            <input type="number"
                                id="PRECIO_UNITARIO"
                                name="PRECIO_UNITARIO"
                                class="form-control form-control-lg shadow-sm @error('PRECIO_UNITARIO') is-invalid @enderror"
                                value="{{ old('PRECIO_UNITARIO', number_format($detalleventa->PRECIO_UNITARIO, 2, '.', '')) }}"
                                step="0.01"
                                min="0.10"
                                required>
                            @error('PRECIO_UNITARIO')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Total calculado (solo visual, no editable) --}}
                        <div class="mb-4">
                            <label for="TOTAL_PRODUCTO" class="form-label fw-semibold">Total Producto (S/)</label>
                            <input type="text"
                                id="TOTAL_PRODUCTO"
                                class="form-control form-control-lg shadow-sm bg-light"
                                value="{{ number_format($detalleventa->CANTIDAD * $detalleventa->PRECIO_UNITARIO, 2, '.', '') }}"
                                readonly>
                        </div>

                        {{-- Botones --}}
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('detalleventas.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-save"></i> Guardar Cambios
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
