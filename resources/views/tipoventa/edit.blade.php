@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Editar Tipo de Venta</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tipoventa.update', $tipoVenta->ID_TIPO_VENTA) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="TIPO" class="form-label">Tipo de Venta</label>
            <input type="text" name="TIPO" id="TIPO" class="form-control" value="{{ old('TIPO', $tipoVenta->TIPO) }}" maxlength="50" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('tipoventa.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
