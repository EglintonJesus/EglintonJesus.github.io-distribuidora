<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>Distribuidora Jeanlucca</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&display=swap" rel="stylesheet" />

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <!-- ===================== -->
    <!--      ESTILOS CSS      -->
    <!-- ===================== -->
    <style>

        /* ---------- BODY ---------- */
        body {
            font-family: 'Figtree', sans-serif !important;
            background-color: #eef2f7 !important;  /* FONDO VISUALMENTE NOTORIO */
            color: #1f2937;
            margin: 0;
            padding: 0;
        }

        /* ---------- HEADER ---------- */
        header {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
        }

        .navbar {
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }

        .navbar-brand,
        .nav-link,
        .btn-link {
            color: white !important;
            font-weight: 600;
        }

        .nav-link:hover {
            color: #dbeafe !important;
            transition: 0.3s;
        }

        /* ---------- SIDEBAR ---------- */
        .sidebar {
            width: 240px;
            background: white;
            border-right: 1px solid #dee2e6;
            padding: 1.2rem;
            min-height: calc(100vh - 60px);
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 0.55rem 0.85rem;
            font-weight: 600;
            color: #374151;
            text-decoration: none;
            border-radius: 0.45rem;
            transition: .2s;
        }

        .sidebar a:hover {
            background: #dbeafe;
            color: #1e40af;
            transform: translateX(4px);
        }

        .sidebar a i {
            margin-right: 10px;
            color: #2563eb;
        }

        /* ---------- MAIN ---------- */
        main {
            flex-grow: 1;
            padding: 2rem;
            background: #eef2f7;  /* IGUAL QUE EL BODY PARA COHERENCIA */
            min-height: calc(100vh - 60px);
        }

        /* ---------- FOOTER ---------- */
        footer {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            text-align: center;
            padding: 1rem;
            font-weight: 600;
            margin-top: auto;
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #dee2e6;
                display: flex;
                flex-wrap: wrap;
                gap: .5rem;
            }

            .sidebar a {
                flex: 1 1 auto;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <!-- ---------- NAVBAR ---------- -->
    <header>
        <nav class="navbar navbar-expand-lg px-4">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <i class="fas fa-truck me-2"></i>Distribuidora Jeanlucca
            </a>

            <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-2">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            <i class="fas fa-home me-1"></i>Inicio
                        </a>
                    </li>

                    @if(session('admin_logged_in'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/admin') }}">
                                <i class="fas fa-user-shield me-1"></i>Administrador
                            </a>
                        </li>

                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link" style="padding: 0;">
                                    <i class="fas fa-sign-out-alt me-1"></i>
                                    Cerrar sesión ({{ session('admin_usuario') }})
                                </button>
                            </form>
                        </li>

                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>Iniciar sesión
                            </a>
                        </li>
                    @endif

                </ul>
            </div>
        </nav>
    </header>

    <!-- ---------- CONTENEDOR PRINCIPAL ---------- -->
    <div class="d-flex">

        {{-- SIDEBAR (ACTIVA SI LA USAS) --}}
        {{--
        <div class="sidebar">
            <a href="#"><i class="fas fa-box"></i> Productos</a>
            <a href="#"><i class="fas fa-warehouse"></i> Inventario</a>
            <a href="#"><i class="fas fa-users"></i> Clientes</a>
            <a href="#"><i class="fas fa-chart-line"></i> Reportes</a>
        </div>
        --}}

        <!-- MAIN CONTENT -->
        <main>
            @yield('content')
        </main>
    </div>

    <!-- ---------- FOOTER ---------- -->
    <footer>
        © {{ date('Y') }} Distribuidora Jeanlucca – Todos los derechos reservados.
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
