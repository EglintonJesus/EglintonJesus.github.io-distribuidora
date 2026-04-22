@extends('layouts.app')

@section('title', 'Listado de Categorías')

@section('content')
<div class="categorias-container min-vh-100 py-4 d-flex flex-column">
    <div class="container flex-grow-1">
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-dark shadow-text">
                <i class="fas fa-tags me-2"></i> Categorías
            </h1>
            <a href="{{ route('categorias.create') }}" class="btn btn-success shadow-sm">
                <i class="fas fa-plus-circle me-1"></i> Nueva Categoría
            </a>
        </div>

        <!-- 🔎 Buscador -->
        <form method="GET" action="{{ route('categorias.index') }}" class="mb-4">
            <div class="input-group shadow-sm">
                <input type="text" id="search-input" name="search" 
                       class="form-control border-0 rounded-start" 
                       placeholder="Buscar categoría..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary rounded-end">
                    <i class="fas fa-search"></i> Buscar
                </button>
            </div>
        </form>

        <!-- Alertas -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(request('search'))
            <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-info-circle me-2"></i> Resultados de la búsqueda para: 
                <strong>{{ request('search') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Tabla -->
        <div class="table-container shadow-lg rounded p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Nombre de la Categoría</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="table-light text-center">
                        @forelse ($categorias as $categoria)
                            <tr>
                                <td>{{ $categoria->NOMBRE_CATEGORIA }}</td>
                                <td>
                                    <form action="{{ route('categorias.destroy', $categoria->ID_CATEGORIA) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Está seguro de eliminar esta categoría?');">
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
                                <td colspan="3" class="text-muted text-center py-4">
                                    <i class="fas fa-exclamation-circle me-1"></i> 
                                    No hay categorías registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Script: Reset búsqueda -->
<script>
document.getElementById('search-input').addEventListener('input', function() {
    if (this.value === '') {
        window.location.href = "{{ route('categorias.index') }}";
    }
});
</script>

<!-- 🎨 ESTILOS: FONDO CON EL MISMO ESTILO DEL DASHBOARD -->
<style>
    .categorias-container {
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

    /* Caja glass */
    .table-container {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 15px;
    }

    .btn {
        transition: transform 0.2s ease-in-out;
    }

    .btn:hover {
        transform: scale(1.05);
    }

    .shadow-text {
        text-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
</style>

<link rel="stylesheet" 
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
