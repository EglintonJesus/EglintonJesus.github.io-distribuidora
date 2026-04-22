@extends('layouts.app')

@section('title', 'Tipos de Documento')

@section('content')
<div class="metodospago-container min-vh-100 py-4 d-flex flex-column">
    <div class="container flex-grow-1">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-dark shadow-text">
                <i class="fas fa-file-alt me-2"></i> Tipos de Documento
            </h1>
            <a href="{{ route('tipodocumento.create') }}" class="btn btn-success shadow-sm">
                <i class="fas fa-plus me-1"></i> Nuevo Tipo
            </a>
        </div>

        {{-- Mensaje de éxito --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Mensaje de búsqueda --}}
        @if(request('search'))
            <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-info-circle me-2"></i> Resultados para:
                <strong>{{ request('search') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Buscador --}}
        <form method="GET" action="{{ route('tipodocumento.index') }}" class="mb-4">
            <div class="row g-2">

                <div class="col-md-8">
                    <div class="input-group shadow-sm">
                        <input type="text" id="search-input" name="search"
                               class="form-control border-0 rounded-start"
                               placeholder="Buscar por tipo de documento..."
                               value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary rounded-end">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                    </div>
                </div>

                <div class="col-md-4">
                    <a href="{{ route('tipodocumento.index') }}"
                       class="btn btn-outline-danger shadow-sm w-100">
                        <i class="fas fa-undo"></i> Restablecer
                    </a>
                </div>

            </div>
        </form>

        {{-- Tabla --}}
        <div class="table-container shadow-lg rounded p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Tipo Documento</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="table-light text-center">
                        @forelse ($tipodocumentos as $tipo)
                            <tr>
                                <td class="fw-semibold">{{ $tipo->TIPO }}</td>

                                <td>
                                    <a href="{{ route('tipodocumento.edit', $tipo->ID_DOCUMENTO) }}"
                                       class="btn btn-warning btn-sm shadow-sm me-1">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>

                                    <form action="{{ route('tipodocumento.destroy', $tipo->ID_DOCUMENTO) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este tipo?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                            <i class="fas fa-trash-alt"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="2" class="text-muted py-4">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    No se encontraron tipos de documento.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

    </div>
</div>

{{-- Reset búsqueda --}}
<script>
document.getElementById('search-input').addEventListener('input', function(){
    if(this.value === ''){
        window.location.href = "{{ route('tipodocumento.index') }}";
    }
});
</script>

<!-- === Estilos IDENTICOS A MARCAS & MÉTODOS DE PAGO === -->
<style>
    .metodospago-container {
        background: linear-gradient(135deg, #e0f7fa, #f1f8e9, #fffde7);
        background-size: 300% 300%;
        animation: gradientShift 20s ease infinite;
        padding: 3rem 1rem;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .table-container {
        background: rgba(255, 255, 255, 0.90);
        backdrop-filter: blur(10px);
        border-radius: 15px;
    }

    .btn {
        transition: transform .2s ease-in-out;
    }
    .btn:hover {
        transform: scale(1.05);
    }

    .shadow-text {
        text-shadow: 0 2px 5px rgba(0,0,0,0.25);
    }
</style>

<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

@endsection
