@extends('layouts.app')

@section('title', 'Listado de Ventas')

@section('content')
<div class="ventas-container min-vh-100 py-4 d-flex flex-column">
    <div class="container flex-grow-1">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-dark shadow-text">
                <i class="fas fa-cash-register me-2"></i> Ventas
            </h1>
            <a href="{{ route('ventas.create') }}" class="btn btn-success shadow-sm">
                <i class="fas fa-plus me-1"></i> Nueva Venta
            </a>
        </div>

        <!-- Alertas -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(request('search') || request('fecha'))
            <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-info-circle me-2"></i> Mostrando resultados
                @if(request('search')) para <strong>{{ request('search') }}</strong> @endif
                @if(request('fecha')) en <strong>{{ request('fecha') }}</strong> @endif
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Buscador + Filtro -->
        <form method="GET" action="{{ route('ventas.index') }}" class="mb-4">
            <div class="row g-2">
                <div class="col-md-5">
                    <div class="input-group shadow-sm">
                        <input type="text" id="search-input" name="search" 
                               class="form-control border-0 rounded-start" 
                               placeholder="Buscar por cliente o usuario..." 
                               value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary rounded-end">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                    </div>
                </div>

                <div class="col-md-3">
                    <input type="date" name="fecha" class="form-control shadow-sm"
                           value="{{ request('fecha') }}">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary shadow-sm w-100">
                        <i class="fas fa-filter"></i> Filtrar
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('ventas.index') }}" class="btn btn-outline-danger shadow-sm w-100">
                        <i class="fas fa-undo"></i> Restablecer
                    </a>
                </div>
            </div>
        </form>

        <!-- Tabla -->
        <div class="table-container shadow-lg rounded p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Cliente</th>
                            <th>Fecha de Venta</th>
                            <th>Total (S/)</th>
                            <th>Registrado por</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="table-light text-center">
                        @forelse($ventas as $venta)
                            <tr>
                                <td class="fw-semibold">{{ $venta->NOMBRES_CLIENTE }} {{ $venta->APELLIDOS_CLIENTE }}</td>

                                <td>{{ \Carbon\Carbon::parse($venta->FECHA_VENTA)->format('d/m/Y H:i') }}</td>

                                <td class="fw-bold text-success">S/{{ number_format($venta->TOTAL, 2) }}</td>

                                <td>{{ $venta->REGISTRADO_POR ?? 'N/A' }}</td>

                                <td>
                                    <a href="{{ route('ventas.show', $venta->ID_VENTA) }}" 
                                       class="btn btn-info btn-sm shadow-sm me-1">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>

                                    <a href="{{ route('ventas.edit', $venta->ID_VENTA) }}" 
                                       class="btn btn-warning btn-sm shadow-sm me-1">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>

                                    <form action="{{ route('ventas.destroy', $venta->ID_VENTA) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta venta?');">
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
                                <td colspan="5" class="text-muted py-4">
                                    <i class="fas fa-exclamation-circle me-1"></i> No hay ventas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- Paginación -->
            @if($ventas instanceof \Illuminate\Pagination\LengthAwarePaginator && $ventas->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $ventas->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Reset búsqueda -->
<script>
document.getElementById('search-input').addEventListener('input', function() {
    if (this.value === '') {
        window.location.href = "{{ route('ventas.index') }}";
    }
});
</script>

<!-- === Estilos EXACTOS del diseño de PRODUCTOS === -->
<style>
    .ventas-container {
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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
