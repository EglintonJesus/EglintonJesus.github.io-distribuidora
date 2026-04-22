@extends('layouts.app')

@section('title', 'Listado de Clientes')

@section('content')
<div class="clientes-container min-vh-100 py-4 d-flex flex-column">
    <div class="container flex-grow-1">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-dark shadow-text">
                <i class="fas fa-users me-2"></i> Clientes
            </h1>

            <!-- BOTÓN CREAR -->
            <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCrearCliente">
                <i class="fas fa-user-plus me-1"></i> Agregar Cliente
            </button>
        </div>

        <!-- Alertas -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Buscador -->
        <form method="GET" action="{{ route('clientes.index') }}" class="mb-4">
            <div class="input-group shadow-sm">
                <input type="text" id="search-input" name="search" 
                       class="form-control border-0 rounded-start" 
                       placeholder="Buscar cliente..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary rounded-end">
                    <i class="fas fa-search"></i> Buscar
                </button>
            </div>
        </form>

        <!-- Tabla -->
        <div class="table-container shadow-lg rounded p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>Tipo Documento</th>
                            <th>N° Documento</th>
                            <th>Nombres</th>
                            <th>Apellidos</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Correo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="table-light">
                        @forelse($clientes as $cliente)
                        <tr>
                            <td>{{ $cliente->TIPO_DOCUMENTO }}</td>
                            <td>{{ $cliente->DNI }}</td>
                            <td>{{ $cliente->NOMBRES }}</td>
                            <td>{{ $cliente->APELLIDOS }}</td>
                            <td>{{ $cliente->TELEFONO ?? '—' }}</td>
                            <td>{{ $cliente->DIRECCION ?? '—' }}</td>
                            <td>{{ $cliente->CORREO ?? '—' }}</td>

                            <td>
                                <!-- BOTÓN EDITAR -->
                                <button class="btn btn-warning btn-sm shadow-sm me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditarCliente{{ $cliente->ID_CLIENTE }}">
                                    <i class="fas fa-edit"></i> Editar
                                </button>

                                <!-- BOTÓN ELIMINAR -->
                                <form action="{{ route('clientes.destroy', $cliente->ID_CLIENTE) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Seguro que deseas eliminar este cliente?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm shadow-sm">
                                        <i class="fas fa-trash-alt"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-muted py-4">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                No hay clientes registrados.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Script: Reinicio búsqueda -->
<script>
document.getElementById('search-input').addEventListener('input', function() {
    if (this.value === '') window.location.href = "{{ route('clientes.index') }}";
});
</script>

<!-- ========================= -->
<!-- MODAL CREAR CLIENTE       -->
<!-- ========================= -->
<div class="modal fade" id="modalCrearCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-2"></i> Registrar Nuevo Cliente
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('clientes.store') }}" method="POST">
                @csrf

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="fw-bold">Tipo Documento:</label>
                            <select name="TIPO_DOCUMENTO" class="form-control" required>
                                <option value="">Seleccione</option>
                                <option value="DNI">DNI</option>
                                <option value="RUC">RUC</option>
                                <option value="Pasaporte">Pasaporte</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="fw-bold">N° Documento:</label>
                            <input type="text" name="DNI" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="fw-bold">Teléfono:</label>
                            <input type="text" name="TELEFONO" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold">Nombres:</label>
                            <input type="text" name="NOMBRES" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold">Apellidos:</label>
                            <input type="text" name="APELLIDOS" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold">Correo:</label>
                            <input type="email" name="CORREO" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold">Dirección:</label>
                            <input type="text" name="DIRECCION" class="form-control">
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary shadow-sm" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary shadow-sm">
                        <i class="fas fa-save me-1"></i> Guardar
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- ========================= -->
<!-- MODALES EDITAR CLIENTE    -->
<!-- ========================= -->
@foreach($clientes as $cliente)
<div class="modal fade" id="modalEditarCliente{{ $cliente->ID_CLIENTE }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg">

            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i> Editar Cliente
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('clientes.update', $cliente->ID_CLIENTE) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="fw-bold">Tipo Documento:</label>
                            <select name="TIPO_DOCUMENTO" class="form-control" required>
                                <option value="DNI" {{ $cliente->TIPO_DOCUMENTO=='DNI'?'selected':'' }}>DNI</option>
                                <option value="RUC" {{ $cliente->TIPO_DOCUMENTO=='RUC'?'selected':'' }}>RUC</option>
                                <option value="Pasaporte" {{ $cliente->TIPO_DOCUMENTO=='Pasaporte'?'selected':'' }}>Pasaporte</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="fw-bold">N° Documento:</label>
                            <input type="text" name="DNI" value="{{ $cliente->DNI }}" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="fw-bold">Teléfono:</label>
                            <input type="text" name="TELEFONO" value="{{ $cliente->TELEFONO }}" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold">Nombres:</label>
                            <input type="text" name="NOMBRES" value="{{ $cliente->NOMBRES }}" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold">Apellidos:</label>
                            <input type="text" name="APELLIDOS" value="{{ $cliente->APELLIDOS }}" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold">Correo:</label>
                            <input type="email" name="CORREO" value="{{ $cliente->CORREO }}" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold">Dirección:</label>
                            <input type="text" name="DIRECCION" value="{{ $cliente->DIRECCION }}" class="form-control">
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary shadow-sm" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-warning shadow-sm">
                        <i class="fas fa-save me-1"></i> Guardar Cambios
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endforeach

<style>
    .clientes-container {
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
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 15px;
    }
</style>

@endsection
