@extends('layouts.app')

@section('title', 'Listado de Proveedores')

@section('content')
<div class="metodospago-container min-vh-100 py-4 d-flex flex-column">
    <div class="container flex-grow-1">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-dark shadow-text">
                <i class="fas fa-truck me-2"></i> Listado de Proveedores
            </h1>
            <a href="{{ route('proveedores.create') }}" class="btn btn-success shadow-sm">
                <i class="fas fa-plus me-1"></i> Nuevo Proveedor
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
        <form method="GET" action="{{ route('proveedores.index') }}" class="mb-4">
            <div class="row g-2">

                <div class="col-md-8">
                    <div class="input-group shadow-sm">
                        <input type="text" id="search-input" name="search"
                               class="form-control border-0 rounded-start"
                               placeholder="Buscar por ID, Nombre, Teléfono o Dirección..."
                               value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary rounded-end">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                    </div>
                </div>

                <div class="col-md-4">
                    <a href="{{ route('proveedores.index') }}"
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
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="table-light text-center">
                        @forelse ($proveedores as $proveedor)
                            <tr>
                                <td class="fw-semibold">{{ $proveedor->NOMBRE_PROVEEDOR }}</td>
                                <td>{{ $proveedor->TELEFONO }}</td>
                                <td>{{ $proveedor->DIRECCION }}</td>

                                <td>
                                    <a href="{{ route('proveedores.edit', $proveedor->ID_PROVEEDOR) }}"
                                       class="btn btn-warning btn-sm shadow-sm me-1">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>

                                    <form action="{{ route('proveedores.destroy', $proveedor->ID_PROVEEDOR) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('¿Deseas eliminar este proveedor?');">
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
                                <td colspan="4" class="text-muted py-4">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    No hay proveedores registrados.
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
    if (this.value === '') {
        window.location.href = "{{ route('proveedores.index') }}";
    }
});
</script>

<!-- === Estilos idénticos al index de Tipos de Venta === -->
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
