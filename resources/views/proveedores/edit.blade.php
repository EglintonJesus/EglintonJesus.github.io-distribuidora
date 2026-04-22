@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Proveedor</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Errores:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('proveedores.update', $proveedor->ID_PROVEEDOR) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="NOMBRE_PROVEEDOR" class="form-label">Nombre del Proveedor:</label>
            <input type="text" name="NOMBRE_PROVEEDOR" class="form-control" value="{{ old('NOMBRE_PROVEEDOR', $proveedor->NOMBRE_PROVEEDOR) }}" required>
        </div>

        <div class="mb-3">
            <label for="TELEFONO" class="form-label">Teléfono:</label>
            <input type="text" name="TELEFONO" class="form-control" value="{{ old('TELEFONO', $proveedor->TELEFONO) }}">
        </div>

        <div class="mb-3">
            <label for="DIRECCION" class="form-label">Dirección:</label>
            <textarea name="DIRECCION" class="form-control">{{ old('DIRECCION', $proveedor->DIRECCION) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
