@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="d-flex justify-content-center align-items-center mt-4 mb-5">
    <div class="card shadow-lg border-0 rounded-4 p-4" style="width: 700px; max-width: 95%;">
        <h2 class="text-center text-primary fw-bold mb-4">Editar Producto</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Errores:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('productos.update', $producto->ID_PRODUCTO) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nombre --}}
            <div class="mb-3">
                <label for="NOMBRE_PRODUCTO" class="form-label fw-semibold">Nombre del Producto</label>
                <input type="text" name="NOMBRE_PRODUCTO" id="NOMBRE_PRODUCTO"
                    class="form-control rounded-3"
                    value="{{ old('NOMBRE_PRODUCTO', $producto->NOMBRE_PRODUCTO) }}" required>
            </div>

            {{-- Descripción --}}
            <div class="mb-3">
                <label for="DESCRIPCION" class="form-label fw-semibold">Descripción</label>
                <textarea name="DESCRIPCION" id="DESCRIPCION"
                    class="form-control rounded-3" rows="2">{{ old('DESCRIPCION', $producto->DESCRIPCION) }}</textarea>
            </div>

            {{-- Precios --}}
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="PRECIO_MAYOR" class="form-label fw-semibold">Precio x Mayor</label>
                    <input type="number" step="0.01" class="form-control rounded-3"
                        name="PRECIO_MAYOR"
                        value="{{ old('PRECIO_MAYOR', $producto->PRECIO_MAYOR) }}" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="PRECIO_MENOR" class="form-label fw-semibold">Precio x Menor</label>
                    <input type="number" step="0.01" class="form-control rounded-3"
                        name="PRECIO_MENOR"
                        value="{{ old('PRECIO_MENOR', $producto->PRECIO_MENOR) }}" required>
                </div>
            </div>

            {{-- Stock de unidades --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Stock en Unidades</label>
                <input type="number" class="form-control rounded-3" name="STOCK_UNIDADES"
                       id="STOCK_UNIDADES"
                       value="{{ old('STOCK_UNIDADES', $producto->STOCK_UNIDADES) }}" required>
            </div>

            {{-- Stock en paquetes --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Stock en Paquetes</label>
                <input type="number" class="form-control rounded-3" name="STOCK_PAQUETES"
                       id="STOCK_PAQUETES"
                       value="{{ old('STOCK_PAQUETES', $producto->STOCK_PAQUETES) }}" required>
            </div>

            {{-- Categoría --}}
            <div class="mb-3">
                <label for="ID_CATEGORIA" class="form-label fw-semibold">Categoría</label>
                <select name="ID_CATEGORIA" class="form-select rounded-3" required>
                    <option value="">Seleccione una categoría</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->ID_CATEGORIA }}"
                            {{ old('ID_CATEGORIA', $producto->ID_CATEGORIA) == $categoria->ID_CATEGORIA ? 'selected' : '' }}>
                            {{ $categoria->NOMBRE_CATEGORIA }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Presentación --}}
            <div class="mb-3">
                <label for="ID_PRESENTACION" class="form-label fw-semibold">Presentación</label>
                <select name="ID_PRESENTACION" class="form-select rounded-3" id="ID_PRESENTACION" required>
                    <option value="">Seleccione una presentación</option>
                    @foreach($presentaciones as $presentacion)
                        <option value="{{ $presentacion->ID_PRESENTACION }}"
                            data-unidades="{{ $presentacion->UNIDADES }}"
                            {{ old('ID_PRESENTACION', $producto->ID_PRESENTACION) == $presentacion->ID_PRESENTACION ? 'selected' : '' }}>
                            {{ $presentacion->NOMBRE_PRESENTACION }} ({{ $presentacion->UNIDADES }} unidades)
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Marca --}}
            <div class="mb-3">
                <label for="ID_MARCA" class="form-label fw-semibold">Marca</label>
                <select name="ID_MARCA" class="form-select rounded-3" required>
                    <option value="">Seleccione una marca</option>
                    @foreach($marcas as $marca)
                        <option value="{{ $marca->ID_MARCA }}"
                            {{ old('ID_MARCA', $producto->ID_MARCA) == $marca->ID_MARCA ? 'selected' : '' }}>
                            {{ $marca->NOMBRE_MARCA }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Proveedor --}}
            <div class="mb-3">
                <label for="ID_PROVEEDOR" class="form-label fw-semibold">Proveedor</label>
                <select name="ID_PROVEEDOR" class="form-select rounded-3" required>
                    <option value="">Seleccione un proveedor</option>
                    @foreach($proveedores as $proveedor)
                        <option value="{{ $proveedor->ID_PROVEEDOR }}"
                            {{ old('ID_PROVEEDOR', $producto->ID_PROVEEDOR) == $proveedor->ID_PROVEEDOR ? 'selected' : '' }}>
                            {{ $proveedor->NOMBRE_PROVEEDOR }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Botones --}}
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary px-4 me-2">Actualizar</button>
                <a href="{{ route('productos.index') }}" class="btn btn-secondary px-4">Cancelar</a>
            </div>
        </form>
    </div>
</div>

{{-- Script para cálculo automático --}}
<script>
document.getElementById('ID_PRESENTACION').addEventListener('change', function () {
    const unidades = this.options[this.selectedIndex].dataset.unidades;
    let paquetes = document.getElementById('STOCK_PAQUETES').value;

    if (paquetes) {
        document.getElementById('STOCK_UNIDADES').value = paquetes * unidades;
    }
});

document.getElementById('STOCK_PAQUETES').addEventListener('input', function () {
    const unidades = document.getElementById('ID_PRESENTACION').options[
        document.getElementById('ID_PRESENTACION').selectedIndex
    ].dataset.unidades;

    document.getElementById('STOCK_UNIDADES').value = this.value * unidades;
});
</script>
@endsection
