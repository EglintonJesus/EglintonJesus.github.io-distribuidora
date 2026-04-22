@extends('layouts.app')

@section('title', 'Editar Presentación')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-warning text-dark text-center rounded-top-4">
                    <h4 class="mb-0">Editar Presentación</h4>
                </div>

                <div class="card-body p-4">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('presentaciones.update', $presentacion->ID_PRESENTACION) }}" 
                          method="POST" class="mt-3">

                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="NOMBRE_PRESENTACION" class="form-label fw-semibold">
                                Nombre de la Presentación
                            </label>

                            <input type="text"
                                   name="NOMBRE_PRESENTACION"
                                   id="NOMBRE_PRESENTACION"
                                   class="form-control @error('NOMBRE_PRESENTACION') is-invalid @enderror"
                                   value="{{ old('NOMBRE_PRESENTACION', $presentacion->NOMBRE_PRESENTACION) }}"
                                   required>

                            @error('NOMBRE_PRESENTACION')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('presentaciones.index') }}" class="btn btn-outline-secondary me-2">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning">
                                Actualizar
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
