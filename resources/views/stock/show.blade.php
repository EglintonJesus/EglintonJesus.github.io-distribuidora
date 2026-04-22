@extends('layouts.app')

@section('title', 'Detalle de Stock')

@section('content')
<div class="stock-container min-vh-100 py-4 d-flex flex-column">
    <div class="container flex-grow-1">

        <!-- ENCABEZADO -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-dark shadow-text">
                <i class="fas fa-box-open me-2"></i> Detalle de Stock
            </h1>
            <a href="{{ route('stock.index') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>

        <!-- TARJETA PRINCIPAL -->
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-body p-4">

                <!-- TÍTULO DEL PRODUCTO -->
                <h2 class="fw-bold text-primary mb-3">
                    {{ $item->producto->NOMBRE_PRODUCTO }}
                </h2>

                <hr>

                <!-- INFORMACIÓN GENERAL -->
                <h5 class="fw-bold text-primary mt-3">📝 Información del Producto</h5>

                <div class="table-container rounded mt-3 p-3">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <tbody>
                            <tr>
                                <th style="width:250px;">Categoría</th>
                                <td>{{ $item->producto->categoria->NOMBRE_CATEGORIA ?? 'Sin categoría' }}</td>
                            </tr>
                            <tr>
                                <th>Marca</th>
                                <td>{{ $item->producto->marca->NOMBRE_MARCA ?? 'Sin marca' }}</td>
                            </tr>
                            <tr>
                                <th>Proveedor</th>
                                <td>{{ $item->producto->proveedor->NOMBRE_PROVEEDOR ?? 'Sin proveedor' }}</td>
                            </tr>
                            <tr>
                                <th>Presentación</th>
                                <td>
                                    {{ $item->presentacion->NOMBRE_PRESENTACION ?? 'Sin presentación' }}
                                    ({{ $item->UNIDADES_POR_PRESENTACION }} unidades por paquete)
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <hr>

                <!-- DETALLE DEL STOCK -->
                <h5 class="fw-bold text-primary mt-4">📦 Detalle del Stock</h5>

                <div class="table-container rounded mt-3 p-3">
                    <table class="table table-hover mb-0 align-middle">
                        <tbody>
                            <tr>
                                <th style="width:250px;">Cantidad de paquetes</th>
                                <td>{{ $item->CANTIDAD_PAQUETES }} paquetes</td>
                            </tr>
                            <tr>
                                <th>Cantidad de unidades sueltas</th>
                                <td>{{ $item->CANTIDAD_UNIDADES }} unidades</td>
                            </tr>
                            <tr class="fw-bold">
                                <th class="text-success">Stock total (calculado)</th>
                                <td class="text-success">
                                    {{ $item->stock_total }} unidades
                                    <br>
                                    <small class="text-muted">
                                        (paquetes × unidades por presentación + unidades sueltas)
                                    </small>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <hr>

                <!-- BOTONES -->
               

            </div>
        </div>

    </div>
</div>

<!-- ESTILOS DEL FONDO DINÁMICO -->
<style>
    .stock-container {
        background: linear-gradient(135deg, #e0f7fa, #f1f8e9, #fffde7);
        background-size: 300% 300%;
        animation: gradientShift 20s ease infinite;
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

    .shadow-text {
        text-shadow: 0 2px 5px rgba(0,0,0,0.25);
    }

    .btn { transition: 0.2s ease-in-out; }
    .btn:hover { transform: scale(1.05); }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
