@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <!-- Tarjeta principal -->
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0">Crear Producto</h4>
                </div>

                <div class="card-body p-4">

                    <!-- Errores -->
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm">
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mt-2 mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ ucfirst($error) }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Formulario -->
                    <form action="{{ route('productos.store') }}" method="POST" class="mt-3">
                        @csrf

                        <div class="row">
                            <!-- Nombre Producto -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Nombre del Producto</label>
                                <input type="text" 
                                       name="NOMBRE_PRODUCTO"
                                       class="form-control form-control-lg shadow-sm @error('NOMBRE_PRODUCTO') is-invalid @enderror"
                                       value="{{ old('NOMBRE_PRODUCTO') }}"
                                       placeholder="Ejemplo: Gaseosa Coca Cola 500ml"
                                       required>
                                @error('NOMBRE_PRODUCTO')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Descripción -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Descripción</label>
                                <textarea 
                                    name="DESCRIPCION"
                                    class="form-control form-control-lg shadow-sm @error('DESCRIPCION') is-invalid @enderror"
                                    rows="1"
                                    placeholder="Descripción del producto (opcional)">{{ old('DESCRIPCION') }}</textarea>
                                @error('DESCRIPCION')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="row">

                            <!-- Precio Mayor -->
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Precio x Mayor (S/)</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="PRECIO_MAYOR"
                                       class="form-control form-control-lg shadow-sm @error('PRECIO_MAYOR') is-invalid @enderror"
                                       value="{{ old('PRECIO_MAYOR') }}"
                                       required>
                                @error('PRECIO_MAYOR')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Precio Menor -->
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Precio x Menor (S/)</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="PRECIO_MENOR"
                                       class="form-control form-control-lg shadow-sm @error('PRECIO_MENOR') is-invalid @enderror"
                                       value="{{ old('PRECIO_MENOR') }}"
                                       required>
                                @error('PRECIO_MENOR')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Stock Unidades -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Stock (Unidades sueltas)</label>
                                <input type="number"
                                       min="0"
                                       name="STOCK_UNIDADES"
                                       class="form-control form-control-lg shadow-sm @error('STOCK_UNIDADES') is-invalid @enderror"
                                       value="{{ old('STOCK_UNIDADES', 0) }}"
                                       required>
                                @error('STOCK_UNIDADES')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Stock Paquetes -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Stock (Paquetes)</label>
                                <input type="number"
                                       min="0"
                                       name="STOCK_PAQUETES"
                                       class="form-control form-control-lg shadow-sm @error('STOCK_PAQUETES') is-invalid @enderror"
                                       value="{{ old('STOCK_PAQUETES', 0) }}">
                                @error('STOCK_PAQUETES')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Categoría -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Categoría</label>
                                <select name="ID_CATEGORIA"
                                        class="form-select form-select-lg shadow-sm @error('ID_CATEGORIA') is-invalid @enderror"
                                        required>
                                    <option value="">Seleccione una categoría</option>
                                    @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->ID_CATEGORIA }}"
                                            {{ old('ID_CATEGORIA') == $categoria->ID_CATEGORIA ? 'selected' : '' }}>
                                            {{ $categoria->NOMBRE_CATEGORIA }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ID_CATEGORIA')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Presentación -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Presentación</label>
                                <select name="ID_PRESENTACION"
                                        class="form-select form-select-lg shadow-sm @error('ID_PRESENTACION') is-invalid @enderror">
                                    <option value="">Seleccione una presentación</option>
                                    @foreach($presentaciones as $presentacion)
                                        <option value="{{ $presentacion->ID_PRESENTACION }}"
                                            {{ old('ID_PRESENTACION') == $presentacion->ID_PRESENTACION ? 'selected' : '' }}>
                                            {{ $presentacion->NOMBRE_PRESENTACION }} 
                                            ({{ $presentacion->UNIDADES }} und)
                                        </option>
                                    @endforeach
                                </select>

                                <small class="text-muted">¿No está en la lista? Ingrese una nueva:</small>
                                <input type="text" 
                                       name="NUEVA_PRESENTACION" 
                                       class="form-control mt-2 shadow-sm"
                                       placeholder="Nueva presentación (opcional)"
                                       value="{{ old('NUEVA_PRESENTACION') }}">
                            </div>
                        </div>

                        <div class="row">
                            <!-- Marca -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Marca</label>
                                <select name="ID_MARCA"
                                        class="form-select form-select-lg shadow-sm @error('ID_MARCA') is-invalid @enderror">
                                    <option value="">Seleccione una marca</option>
                                    @foreach($marcas as $marca)
                                        <option value="{{ $marca->ID_MARCA }}"
                                            {{ old('ID_MARCA') == $marca->ID_MARCA ? 'selected' : '' }}>
                                            {{ $marca->NOMBRE_MARCA }}
                                        </option>
                                    @endforeach
                                </select>

                                <small class="text-muted">¿Nueva marca?</small>
                                <input type="text" 
                                       name="NUEVA_MARCA"
                                       class="form-control mt-2 shadow-sm"
                                       placeholder="Nueva marca (opcional)"
                                       value="{{ old('NUEVA_MARCA') }}">
                            </div>

                            <!-- Proveedor -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">Proveedor</label>
                                <select name="ID_PROVEEDOR"
                                        class="form-select form-select-lg shadow-sm @error('ID_PROVEEDOR') is-invalid @enderror">
                                    <option value="">Seleccione un proveedor</option>
                                    @foreach($proveedores as $proveedor)
                                        <option value="{{ $proveedor->ID_PROVEEDOR }}"
                                            {{ old('ID_PROVEEDOR') == $proveedor->ID_PROVEEDOR ? 'selected' : '' }}>
                                            {{ $proveedor->NOMBRE_PROVEEDOR }}
                                        </option>
                                    @endforeach
                                </select>

                                <small class="text-muted">¿Nuevo proveedor?</small>
                                <input type="text" 
                                       name="NUEVO_PROVEEDOR"
                                       class="form-control mt-2 shadow-sm"
                                       placeholder="Nuevo proveedor (opcional)"
                                       value="{{ old('NUEVO_PROVEEDOR') }}">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary me-2 px-4">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                Guardar
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
