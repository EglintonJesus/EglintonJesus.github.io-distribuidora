@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Tipo de Documento</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>¡Error!</strong> Por favor corrige los siguientes campos:<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tipodocumento.update', $tipodocumento->ID_DOCUMENTO) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="TIPO">Tipo de Documento</label>
            <input type="text" name="TIPO" class="form-control" id="TIPO" value="{{ old('TIPO', $tipodocumento->TIPO) }}" required maxlength="50">
        </div>

        <button type="submit" class="btn btn-primary mt-3">Actualizar</button>
        <a href="{{ route('tipodocumento.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</div>
@endsection
