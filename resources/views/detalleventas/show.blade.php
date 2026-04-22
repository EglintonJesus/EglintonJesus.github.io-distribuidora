@extends('layouts.app')

@section('title', 'Detalle de Venta')

@section('content')
<div class="container py-5 d-flex justify-content-center">
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 700px; width: 100%;">
        <div class="card-header bg-primary text-white text-center rounded-top-4">
            <h3 class="mb-0"><i class="fas fa-file-invoice-dollar me-2"></i> Boleta de Venta</h3>
        </div>

        <div class="card-body p-4">

            {{-- 🧾 Información general de la venta --}}
            <div class="text-center mb-4 border-bottom pb-3">
                <h5 class="fw-bold mb-3 text-uppercase">Distribuidora Jeanlucca - Comprobante de Venta</h5>
                <p class="mb-1"><strong>Cliente:</strong> {{ $detalleventa->venta->NOMBRES_CLIENTE ?? 'N/A' }} {{ $detalleventa->venta->APELLIDOS_CLIENTE ?? '' }}</p>
                <p class="mb-1"><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($detalleventa->venta->FECHA_VENTA)->format('d/m/Y H:i') }}</p>
                <p class="mb-1"><strong>Método de Pago:</strong> {{ $detalleventa->venta->metodoPago->TIPO_PAGO ?? 'N/A' }}</p>
                <p class="mb-0"><strong>Documento:</strong> {{ $detalleventa->venta->tipoDocumento->TIPO ?? 'N/A' }}</p>
            </div>

            {{-- 📦 Tabla de productos --}}
            <div class="table-responsive mb-3">
                <table class="table table-sm table-borderless align-middle">
                    <thead class="border-bottom border-2 border-primary text-primary text-center">
                        <tr>
                            <th class="text-start">Producto</th>
                            <th class="text-center">Cant.</th>
                            <th class="text-center">P. Unit.</th>
                            <th class="text-end">Importe</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $productosAgrupados = $detalleventa->venta->detalles->groupBy('NOMBRE_PRODUCTO');
                        @endphp

                        @forelse($productosAgrupados as $nombre => $items)
                            @php
                                $cantidadTotal = $items->sum('CANTIDAD');
                                $precioUnitario = $items->first()->PRECIO_UNITARIO;
                                $total = $items->sum('total_producto');
                            @endphp
                            <tr>
                                <td class="text-start">{{ $nombre }}</td>
                                <td class="text-center">{{ $cantidadTotal }}</td>
                                <td class="text-center">S/ {{ number_format($precioUnitario, 2) }}</td>
                                <td class="text-end fw-bold text-success">S/ {{ number_format($total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    <i class="fas fa-exclamation-circle me-1"></i> No hay productos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 🧮 Totales --}}
            <div class="border-top pt-3">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th class="text-end">Subtotal:</th>
                        <td class="text-end">S/ {{ number_format($detalleventa->venta->SUBTOTAL ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <th class="text-end">IGV (18%):</th>
                        <td class="text-end">S/ {{ number_format($detalleventa->venta->IGV ?? 0, 2) }}</td>
                    </tr>
                    <tr class="border-top border-2 border-primary">
                        <th class="text-end text-primary fs-5">Total:</th>
                        <td class="text-end text-success fw-bold fs-5">S/ {{ number_format($detalleventa->venta->TOTAL ?? 0, 2) }}</td>
                    </tr>
                </table>
            </div>

            {{-- ✍️ Registrado por --}}
            <div class="mt-4 text-muted small text-end">
                <p class="mb-0"><strong>Registrado por:</strong> {{ $detalleventa->venta->REGISTRADO_POR ?? 'N/A' }}</p>
            </div>

            {{-- 🔙 Botón regresar --}}
            <div class="text-center mt-4">
                <a href="{{ route('detalleventas.index') }}" class="btn btn-secondary px-4">
                    <i class="fas fa-arrow-left me-1"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>

{{-- 🎨 Estilos --}}
<style>
    .card {
        border-radius: 18px;
        background-color: #fffdfd;
    }
    table th, table td {
        vertical-align: middle;
        font-size: 0.95rem;
    }
    thead th {
        font-weight: 600;
    }
</style>

{{-- FontAwesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
