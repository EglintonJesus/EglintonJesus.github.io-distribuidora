@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Método de Pago</h1>

    <form action="{{ route('metodospago.update', $metodospago->ID_PAGO) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="TIPO_PAGO" class="form-label">Tipo de Pago</label>
            <input type="text" name="TIPO_PAGO" class="form-control @error('TIPO_PAGO') is-invalid @enderror" value="{{ old('TIPO_PAGO', $metodospago->TIPO_PAGO) }}" required>
            @error('TIPO_PAGO')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('metodospago.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
