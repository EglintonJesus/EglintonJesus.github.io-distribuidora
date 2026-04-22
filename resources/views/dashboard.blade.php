@extends('layouts.app')

@section('content')
<div class="dashboard-container min-vh-100 d-flex flex-column align-items-center justify-content-center">
    <div class="container text-center">
        
        <!-- 🌟 Encabezado -->
        <div class="mb-5">
            <h1 class="fw-bold display-4 text-dark shadow-text">🎯 Panel de Control</h1>
            <p class="lead text-muted">Bienvenido, <strong>{{ session('admin_usuario') }}</strong></p>
        </div>

        <!-- 📦 APARTADO ESPECIAL DE STOCK (AHORA COMPLETAMENTE CLIQUEABLE) -->
        <a href="{{ route('stock.index') }}" class="text-decoration-none text-dark">
            <div class="stock-panel mb-5 p-4 rounded shadow-sm text-start">
                <h2 class="fw-bold mb-2">
                    <i class="fas fa-warehouse me-2 text-primary"></i>
                    Estado de Stock
                </h2>

                <p class="text-muted mb-3">Consulta rápida del inventario total y su estado actual.</p>

                <div class="btn btn-primary mt-2">
                    <i class="fas fa-box-open me-2"></i> Ver Stock Completo
                </div>
            </div>
        </a>

        <!-- 🔗 Tarjetas -->
        @php
            $links = [
                ['label' => 'Categorías', 'route' => 'categorias.index', 'color' => 'primary', 'icon' => 'fa-tags'],
                ['label' => 'Clientes', 'route' => 'clientes.index', 'color' => 'success', 'icon' => 'fa-users'],
                ['label' => 'Productos', 'route' => 'productos.index', 'color' => 'warning', 'icon' => 'fa-boxes'],
                ['label' => 'Ventas', 'route' => 'ventas.index', 'color' => 'info', 'icon' => 'fa-shopping-cart'],
                ['label' => 'Métodos de Pago', 'route' => 'metodospago.index', 'color' => 'dark', 'icon' => 'fa-credit-card'],
                ['label' => 'Presentaciones', 'route' => 'presentaciones.index', 'color' => 'primary', 'icon' => 'fa-cubes'],
                ['label' => 'Marcas', 'route' => 'marcas.index', 'color' => 'success', 'icon' => 'fa-trademark'],
                ['label' => 'Tipo de Documento', 'route' => 'tipodocumento.index', 'color' => 'warning', 'icon' => 'fa-id-card'],
                ['label' => 'Tipo de Venta', 'route' => 'tipoventa.index', 'color' => 'info', 'icon' => 'fa-receipt'],
                ['label' => 'Proveedores', 'route' => 'proveedores.index', 'color' => 'secondary', 'icon' => 'fa-truck-loading'],
            ];
        @endphp

        <div class="row justify-content-center g-4">
            @foreach($links as $link)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route($link['route']) }}" class="text-decoration-none">
                        <div class="card-tile gradient-{{ $link['color'] }}">
                            <div class="tile-content text-center text-white">
                                <i class="fas {{ $link['icon'] }} fa-3x mb-3"></i>
                                <h4 class="fw-bold text-uppercase">{{ $link['label'] }}</h4>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

    </div>
</div>

<!-- 🎨 ESTILOS -->
<style>
    .dashboard-container {
        background: linear-gradient(135deg, #e0f7fa, #f1f8e9, #fffde7);
        background-size: 300% 300%;
        animation: gradientShift 20s ease infinite;
        overflow-x: hidden;
        padding: 3rem 1rem;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* 🧩 Tarjetas */
    .card-tile {
        border-radius: 20px;
        padding: 2.5rem 1rem;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        will-change: transform; /* 🔥 evita que las otras tarjetas se muevan */
    }

    .card-tile:hover {
        transform: translateY(-8px) scale(1.03); /* 🔥 ahora solo se mueve ella */
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.25);
        z-index: 10; /* evita que empuje las otras */
    }

    /* ✨ Brillo dinámico */
    .card-tile::after {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 80%;
        height: 100%;
        background: linear-gradient(120deg, rgba(255,255,255,0.25), rgba(255,255,255,0));
        transform: skewX(-25deg);
        transition: left 0.7s ease;
    }

    .card-tile:hover::after {
        left: 150%;
    }

    /* 🎨 Gradientes */
    .gradient-primary { background: linear-gradient(135deg, #42a5f5, #1e88e5); }
    .gradient-success { background: linear-gradient(135deg, #66bb6a, #388e3c); }
    .gradient-warning { background: linear-gradient(135deg, #ffca28, #f57f17); }
    .gradient-info { background: linear-gradient(135deg, #26c6da, #0097a7); }
    .gradient-secondary { background: linear-gradient(135deg, #90a4ae, #607d8b); }
    .gradient-dark { background: linear-gradient(135deg, #455a64, #263238); }

    /* 📦 Panel especial de stock (ahora cliqueable completo) */
    .stock-panel {
        background: #ffffff;
        border-left: 10px solid #1e88e5;
        transition: all 0.3s ease;
        max-width: 900px;
        margin: 0 auto;
    }

    .stock-panel:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 28px rgba(0,0,0,0.15);
    }

    .shadow-text {
        text-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
