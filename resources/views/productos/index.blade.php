@extends('layouts.app')

@section('title', 'Listado de Productos')

@section('content')
<div class="productos-container min-vh-100 py-4 d-flex flex-column">
    <div class="container flex-grow-1">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-dark shadow-text">
                <i class="fas fa-boxes-stacked me-2"></i> Productos
            </h1>
            <a href="{{ route('productos.create') }}" class="btn btn-success shadow-sm">
                <i class="fas fa-plus me-1"></i> Agregar Producto
            </a>
        </div>

        <!-- Alertas -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(request('search'))
            <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-info-circle me-2"></i> Resultados para: 
                <strong>{{ request('search') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Buscador -->
        <form method="GET" action="{{ route('productos.index') }}" class="mb-4">
            <div class="input-group shadow-sm">
                <input type="text" id="search-input" name="search" 
                       class="form-control border-0 rounded-start" 
                       placeholder="Buscar producto..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary rounded-end">
                    <i class="fas fa-search"></i> Buscar
                </button>
            </div>
        </form>

        <!-- Tabla -->
        <div class="table-container shadow-lg rounded p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Presentación</th>
                            <th>Marca</th>
                            <th>Proveedor</th>
                            <th>Precio Mayor</th>
                            <th>Precio Menor</th>
                            <th>Stock (Unidades)</th>
                            <th>Stock (Paquetes)</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="table-light text-center">
                        @forelse($productos as $producto)
                            <tr>
                                <td>{{ $producto->NOMBRE_PRODUCTO }}</td>
                                <td>{{ $producto->categoria->NOMBRE_CATEGORIA ?? 'N/A' }}</td>
                                <td>{{ $producto->presentacion->NOMBRE_PRESENTACION ?? 'N/A' }}</td>
                                <td>{{ $producto->marca->NOMBRE_MARCA ?? 'N/A' }}</td>
                                <td>{{ $producto->proveedor->NOMBRE_PROVEEDOR ?? 'N/A' }}</td>

                                <td>S/{{ number_format($producto->PRECIO_MAYOR, 2) }}</td>
                                <td>S/{{ number_format($producto->PRECIO_MENOR, 2) }}</td>

                                <td>{{ $producto->STOCK_UNIDADES }}</td>
                                <td>{{ $producto->STOCK_PAQUETES }}</td>

                                <td>
                                    <a href="{{ route('productos.edit', $producto->ID_PRODUCTO) }}" 
                                       class="btn btn-warning btn-sm shadow-sm me-1">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>

                                    <form action="{{ route('productos.destroy', $producto->ID_PRODUCTO) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm shadow-sm" type="submit">
                                            <i class="fas fa-trash-alt"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="10" class="text-muted text-center py-4">
                                    <i class="fas fa-exclamation-circle me-1"></i> 
                                    No hay productos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Reset búsqueda -->
<script>
document.getElementById('search-input').addEventListener('input', function() {
    if (this.value === '') {
        window.location.href = "{{ route('productos.index') }}";
    }
});
</script>

<!-- Estilos unificados (mismo diseño del index de Clientes) -->
<style>
    .productos-container {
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
        transition: transform 0.2s ease-in-out;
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
