@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0"><i class="fas fa-receipt me-2"></i> Boleta de Venta #{{ $venta->ID_VENTA }}</h4>
                </div>

                <div class="card-body p-4">

                    {{-- Información del Cliente --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5 class="fw-bold">Cliente:</h5>
                            <p>{{ $venta->NOMBRES_CLIENTE }} {{ $venta->APELLIDOS_CLIENTE }}</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h5 class="fw-bold">Fecha de Venta:</h5>
                            <p>{{ \Carbon\Carbon::parse($venta->FECHA_VENTA)->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    {{-- Método de Pago y Documento --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Método de Pago:</strong> {{ optional($venta->metodoPago)->TIPO_PAGO ?? '' }}
                        </div>
                        <div class="col-md-6 text-md-end">
                            <strong>Tipo de Documento:</strong> {{ optional($venta->tipoDocumento)->TIPO ?? '' }}
                        </div>
                    </div>

                    {{-- Productos --}}
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered text-center align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Tipo</th>
                                    <th>Precio Unitario (S/)</th>
                                    <th>Total (S/)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(json_decode($venta->PRODUCTOS, true) as $index => $p)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $p['NOMBRE_PRODUCTO'] }}</td>
                                        <td>{{ $p['CANTIDAD'] }}</td>
                                        <td>{{ $p['TIPO'] === 'unidad' ? 'Por Unidad' : 'Por Paquete' }}</td>
                                        <td>{{ number_format($p['PRECIO'], 2) }}</td>
                                        <td>{{ number_format($p['PRECIO'] * $p['CANTIDAD'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Totales --}}
                    <div class="row justify-content-end mb-4">
                        <div class="col-md-4">
                            <table class="table table-borderless text-end">
                                <tr>
                                    <th>Subtotal:</th>
                                    <td>S/ {{ number_format($venta->SUBTOTAL, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>IGV (18%):</th>
                                    <td>S/ {{ number_format($venta->IGV, 2) }}</td>
                                </tr>
                                <tr class="fw-bold border-top">
                                    <th>Total:</th>
                                    <td>S/ {{ number_format($venta->TOTAL, 2) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- Registrado por --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Registrado por:</strong> {{ $venta->REGISTRADO_POR }}
                        </div>
                    </div>

                    {{-- Botón Volver --}}
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary px-4">Volver</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
.card { border-radius: 18px; }
.table th, .table td { vertical-align: middle; }
</style>
@endsection
