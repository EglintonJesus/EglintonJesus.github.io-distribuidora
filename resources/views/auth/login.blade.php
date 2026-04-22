@extends('layouts.auth')

@section('content')
<div 
    class="d-flex justify-content-center align-items-center position-relative" 
    style="min-height: 100vh; 
           background: url('{{ asset('images/DistribuidoraJeanlucca.png') }}') no-repeat center center fixed; 
           background-size: cover;"
>
    <!-- Overlay -->
    <div style="position: absolute; top:0; left:0; width:100%; height:100%; 
                background: rgba(0,0,0,0.6); backdrop-filter: blur(2px);"></div>

    <!-- Card -->
    <div class="card shadow-lg position-relative animate__animated animate__fadeInUp" 
         style="width: 100%; max-width: 420px; border-radius: 16px; 
                background: rgba(255, 255, 255, 0.88); 
                backdrop-filter: blur(8px); z-index: 1;">

        <!-- Header -->
        <div class="card-header text-center text-white" 
             style="border-top-left-radius: 16px; border-top-right-radius: 16px; 
                    background: linear-gradient(135deg, #007bff, #0056b3);">
            <h2 class="mb-1 fw-bold">Distribuidora Jeanlucca</h2>
            <small class="opacity-75">Inicia sesión para continuar</small>
        </div>

        <!-- Body -->
        <div class="card-body p-4">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->has('USUARIO'))
                <div class="alert alert-danger">{{ $errors->first('USUARIO') }}</div>
            @endif

            @if($errors->has('CONTRASENA'))
                <div class="alert alert-danger">{{ $errors->first('CONTRASENA') }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <!-- Usuario -->
                <div class="mb-3">
                    <label for="USUARIO" class="form-label fw-semibold">Usuario</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="fas fa-user text-primary"></i>
                        </span>
                        <input
                            type="text"
                            name="USUARIO"
                            id="USUARIO"
                            class="form-control @error('USUARIO') is-invalid @enderror"
                            value="{{ old('USUARIO') }}"
                            placeholder="Ingresa tu usuario"
                            required
                            autofocus
                            style="border-radius: 0 10px 10px 0; transition: all 0.3s;"
                            onfocus="this.style.boxShadow='0 0 0 3px rgba(0,123,255,0.3)'"
                            onblur="this.style.boxShadow='none'"
                        >
                        @error('USUARIO')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Contraseña -->
                <div class="mb-4">
                    <label for="CONTRASENA" class="form-label fw-semibold">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="fas fa-lock text-primary"></i>
                        </span>
                        <input
                            type="password"
                            name="CONTRASENA"
                            id="CONTRASENA"
                            class="form-control @error('CONTRASENA') is-invalid @enderror"
                            placeholder="••••••••"
                            required
                            style="border-radius: 0 10px 10px 0; transition: all 0.3s;"
                            onfocus="this.style.boxShadow='0 0 0 3px rgba(0,123,255,0.3)'"
                            onblur="this.style.boxShadow='none'"
                        >
                        @error('CONTRASENA')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Botón -->
                <button type="submit" 
                        class="btn w-100 fw-bold shadow-sm" 
                        style="border-radius: 10px; padding: 10px; font-size: 16px;
                               background: linear-gradient(135deg, #007bff, #0056b3); 
                               color: #fff; border: none; transition: 0.3s;"
                        onmouseover="this.style.background='linear-gradient(135deg, #0056b3, #003d80)'"
                        onmouseout="this.style.background='linear-gradient(135deg, #007bff, #0056b3)'">
                    <i class="fas fa-sign-in-alt me-2"></i> Ingresar
                </button>
            </form>
        </div>

        <!-- Footer -->
        <div class="card-footer text-center text-muted small" 
             style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px; background: rgba(255,255,255,0.85);">
            &copy; {{ date('Y') }} Distribuidora Jeanlucca
        </div>
    </div>
</div>

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
