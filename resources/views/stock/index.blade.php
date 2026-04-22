@extends('layouts.app')

@section('title', 'Control de Stock')

@section('content')
<div class="stock-container min-vh-100 py-4 d-flex flex-column">
    <div class="container flex-grow-1">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-dark shadow-text">
                <i class="fas fa-boxes-stacked me-2"></i> Control de Stock
            </h1>
        </div>

        <!-- MENSAJE DE ÉXITO -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- TARJETAS RESUMEN -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm p-4 text-center border-0 rounded-3">
                    <h6 class="text-secondary">Productos Únicos</h6>
                    <h2 class="fw-bold text-primary">
                        {{ $stock->groupBy('ID_PRODUCTO')->count() }}
                    </h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm p-4 text-center border-0 rounded-3">
                    <h6 class="text-secondary">Stock Total</h6>
                    <h2 class="fw-bold text-success">
                        {{ $stock->sum('stock_total') }}
                    </h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm p-4 text-center border-0 rounded-3">
                    <h6 class="text-secondary">Bajo Stock (&lt; 10)</h6>
                    <h2 class="fw-bold text-danger">
                        {{ $stock->where('stock_total', '<', 10)->count() }}
                    </h2>
                </div>
            </div>
        </div>

        <!-- NUEVO GRÁFICO -->
        <div class="card shadow-lg border-0 mb-4">
            <div class="card-header bg-info text-white fw-bold d-flex align-items-center">
                <i class="fas fa-chart-line me-2"></i> Estadísticas de Stock por Producto
            </div>
            <div class="card-body">
                <canvas id="stockChart" height="130"></canvas>
            </div>
        </div>

        <!-- TABLA DE STOCK -->
        <div class="table-container shadow-lg rounded p-3">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Categoría</th>
                            <th>Producto</th>
                            <th>Marca</th>
                            <th>Presentación</th>
                            <th>Unidades</th>
                            <th>Paquetes</th>
                            <th>Proveedor</th>
                            <th>Stock Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stock as $item)
                            <tr>
                                <td>{{ $item->producto->categoria->NOMBRE_CATEGORIA ?? '-' }}</td>
                                <td>{{ $item->producto->NOMBRE_PRODUCTO ?? '-' }}</td>
                                <td>{{ $item->producto->marca->NOMBRE_MARCA ?? '-' }}</td>
                                <td>{{ $item->presentacion->NOMBRE_PRESENTACION ?? '-' }}</td>
                                <td>{{ $item->CANTIDAD_UNIDADES }}</td>
                                <td>{{ $item->CANTIDAD_PAQUETES }}</td>
                                <td>{{ $item->producto->proveedor->NOMBRE_PROVEEDOR ?? '-' }}</td>
                                <td class="fw-bold">
                                    @if($item->stock_total < 10)
                                        <span class="text-danger">{{ $item->stock_total }}</span>
                                    @else
                                        <span class="text-success">{{ $item->stock_total }}</span>
                                    @endif
                                </td>
                                <td>

    <a href="{{ route('stock.show', $item->ID_STOCK) }}" class="btn btn-info btn-sm shadow-sm me-1">
        <i class="fas fa-eye"></i>
    </a>
                                    <form action="{{ route('stock.destroy', $item->ID_STOCK) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm shadow-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-muted py-4">
                                    <i class="fas fa-exclamation-circle me-1"></i> No hay registros de stock.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- SCRIPT CHART -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('stockChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(54,162,235,0.9)');
    gradient.addColorStop(1, 'rgba(54,162,235,0.3)');

    const colores = @json($totales).map(valor => {
        if (valor < 10) return 'rgba(255, 99, 132, 0.9)';
        if (valor < 30) return 'rgba(255, 205, 86, 0.9)';
        return 'rgba(75, 192, 192, 0.9)';
    });

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Cantidad en Stock',
                data: @json($totales),
                backgroundColor: colores,
                borderWidth: 1,
                borderRadius: 8,
                hoverBackgroundColor: 'rgba(33,150,243,0.9)',
                hoverBorderColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            animations: { tension: { duration: 1500, easing: 'easeOutBounce' } },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleFont: { size: 16, weight: 'bold' },
                    bodyFont: { size: 14 },
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            const value = context.raw;
                            let estado = '';
                            if (value < 10) estado = '🔴 Bajo stock';
                            else if (value < 30) estado = '🟡 Stock medio';
                            else estado = '🟢 Stock alto';
                            return `${value} unidades — ${estado}`;
                        }
                    }
                }
            },
            scales: {
                x: { ticks: { font: { size: 13 } } },
                y: { beginAtZero: true, ticks: { stepSize: 5, font: { size: 13 } },
                     grid: { borderDash: [5,5], color: "rgba(0,0,0,0.1)" } }
            }
        }
    });
</script>

<!-- ESTILOS DEL FONDO ANIMADO -->
<style>
    .stock-container {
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
        background: rgba(255,255,255,0.90);
        backdrop-filter: blur(10px);
        border-radius: 15px;
    }
    .shadow-text { text-shadow: 0 2px 5px rgba(0,0,0,0.25); }
    .btn { transition: transform .2s ease-in-out; }
    .btn:hover { transform: scale(1.05); }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
