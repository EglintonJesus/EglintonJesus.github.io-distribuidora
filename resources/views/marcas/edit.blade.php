@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Marca</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>¡Error!</strong> Revisa los campos:<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('marcas.update', $marca->ID_MARCA) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="NOMBRE_MARCA" class="form-label">Nombre de Marca:</label>
            <input type="text" name="NOMBRE_MARCA" class="form-control" value="{{ old('NOMBRE_MARCA', $marca->NOMBRE_MARCA) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('marcas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
