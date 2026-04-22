@extends('layouts.app')

@section('title', 'Listado de Detalles de Ventas')

@section('content')
<div class="detalleventas-container min-vh-100 py-4 d-flex flex-column">
    <div class="container flex-grow-1">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-light">
                <i class="fas fa-file-invoice-dollar me-2"></i> Detalle de Ventas
            </h1>
            <a href="{{ route('detalleventas.create') }}" class="btn btn-success shadow-sm">
                <i class="fas fa-plus me-1"></i> Nuevo Detalle
            </a>
        </div>

        <!-- Buscador -->
        <form method="GET" action="{{ route('detalleventas.index') }}" class="mb-3">
            <div class="input-group shadow-sm">
                <input type="text" id="search-input" name="search" 
                       class="form-control form-control-sm border-0 rounded-start"
                       placeholder="Buscar por cliente o producto..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary btn-sm rounded-end">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>

        <!-- Alertas -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(request('search'))
            <div class="alert alert-info alert-dismissible fade show shadow-sm">
                Resultados para: <strong>{{ request('search') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Tabla -->
        <div class="table-container shadow-lg rounded p-3">
            <div class="table-responsive" style="max-height: 430px; overflow-y:auto;">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Cliente</th>
                            <th>Fecha de Venta</th>
                            <th>Productos</th>
                            <th>IGV (18%)</th>
                            <th>Total (S/.)</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="text-center">
                        @php
                            $ventasAgrupadas = $detalleventas->groupBy('ID_VENTA');
                        @endphp

                        @forelse($ventasAgrupadas as $idVenta => $detalles)
                            @php
                                $venta = $detalles->first()->venta;
                                $igv = ($venta->TOTAL ?? 0) * 0.18;
                            @endphp
                            <tr>
                                <td class="fw-bold">
                                    {{ $venta->NOMBRES_CLIENTE ?? 'N/A' }} {{ $venta->APELLIDOS_CLIENTE ?? '' }}
                                </td>

                                <td>
                                    {{ $venta->FECHA_VENTA ? \Carbon\Carbon::parse($venta->FECHA_VENTA)->format('d/m/Y H:i') : 'No registrada' }}
                                </td>

                                <td>
                                    @foreach($detalles as $detalle)
                                        <span class="badge bg-secondary mb-1">
                                            {{ $detalle->producto->NOMBRE_PRODUCTO ?? 'Producto' }} (x{{ $detalle->CANTIDAD }})
                                        </span><br>
                                    @endforeach
                                </td>

                                <td class="text-warning fw-bold">
                                    S/ {{ number_format($igv, 2) }}
                                </td>

                                <td class="fw-bold text-success">
                                    S/ {{ number_format($venta->TOTAL ?? 0, 2) }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('detalleventas.show', $detalles->first()->ID_DETALLE) }}" 
                                        class="btn btn-info btn-sm text-white shadow-sm me-1">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <form action="{{ route('detalleventas.destroy', $detalles->first()->ID_DETALLE) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted py-4">
                                    <i class="fas fa-exclamation-circle me-1"></i> No hay registros.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

    </div>
</div>

<script>
    document.getElementById('search-input').addEventListener('input', function() {
        if (this.value === '') {
            window.location.href = "{{ route('detalleventas.index') }}";
        }
    });
</script>

<style>
    .detalleventas-container {
        background: linear-gradient(135deg, #373B44, #4286f4);
        background-size: cover;
    }

    .table-container {
        background: #ffffffdd;
        border-radius: 15px;
        backdrop-filter: blur(6px);
    }

    .btn:hover {
        transform: scale(1.05);
    }
</style>

<link rel="stylesheet" 
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
