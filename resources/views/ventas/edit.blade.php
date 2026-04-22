@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12 col-lg-10">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i> Editar Venta #{{ $venta->ID_VENTA }}</h4>
                </div>

                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm">
                            <strong>Corrige los siguientes errores:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ strtoupper($error) }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('ventas.update', $venta->ID_VENTA) }}" method="POST" class="mt-3">
                        @csrf
                        @method('PUT')

                        {{-- Cliente --}}
                        <div class="mb-4">
                            <label for="ID_CLIENTE" class="form-label fw-semibold">Cliente</label>
                            <select name="ID_CLIENTE" id="ID_CLIENTE" class="form-select form-select-lg shadow-sm" required>
                                <option value="">Seleccione un cliente</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->ID_CLIENTE }}"
                                        data-nombres="{{ $cliente->NOMBRES }}"
                                        data-apellidos="{{ $cliente->APELLIDOS }}"
                                        {{ $cliente->ID_CLIENTE == $venta->ID_CLIENTE ? 'selected' : '' }}>
                                        {{ $cliente->NOMBRES }} {{ $cliente->APELLIDOS }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <input type="hidden" name="NOMBRES_CLIENTE" id="NOMBRES_CLIENTE" value="{{ $venta->NOMBRES_CLIENTE }}">
                        <input type="hidden" name="APELLIDOS_CLIENTE" id="APELLIDOS_CLIENTE" value="{{ $venta->APELLIDOS_CLIENTE }}">

                        {{-- Productos --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Productos</label>

                            <div id="productos-container">

                                @foreach(json_decode($venta->PRODUCTOS, true) as $i => $p)

                                <div class="producto-item row g-3 align-items-end mb-3">

                                    <div class="col-md-3">
                                        <label class="form-label">Producto</label>
                                        <select name="productos[{{ $i }}][ID_PRODUCTO]" class="form-select shadow-sm producto-select" required>
                                            <option value="">Seleccione un producto</option>
                                            @foreach($productos as $producto)
                                                <option value="{{ $producto->ID_PRODUCTO }}"
                                                    data-nombre="{{ $producto->NOMBRE_PRODUCTO }}"
                                                    data-precio_menor="{{ $producto->PRECIO_MENOR }}"
                                                    data-precio_mayor="{{ $producto->PRECIO_MAYOR }}"
                                                    {{ $producto->ID_PRODUCTO == $p['ID_PRODUCTO'] ? 'selected' : '' }}>
                                                    {{ $producto->NOMBRE_PRODUCTO }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Cantidad</label>
                                        <input type="number" name="productos[{{ $i }}][CANTIDAD]" class="form-control shadow-sm cantidad-input" min="1" value="{{ $p['CANTIDAD'] }}" required>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Tipo</label>
                                        <select name="productos[{{ $i }}][TIPO]" class="form-select tipo-select" required>
                                            <option value="">Seleccione</option>
                                            <option value="unidad" {{ $p['TIPO'] == 'unidad' ? 'selected' : '' }}>Unidad</option>
                                            <option value="paquete" {{ $p['TIPO'] == 'paquete' ? 'selected' : '' }}>Paquete</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Precio Unitario</label>
                                        <input type="number" class="form-control shadow-sm precio-input" value="{{ $p['PRECIO'] }}" readonly>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Total</label>
                                        <input type="number" class="form-control shadow-sm total-input" value="{{ $p['PRECIO'] * $p['CANTIDAD'] }}" readonly>
                                    </div>

                                    <div class="col-md-1 text-center">
                                        <button type="button" class="btn btn-danger btn-sm eliminar-producto">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>

                                    <input type="hidden" name="productos[{{ $i }}][NOMBRE_PRODUCTO]" class="nombre-producto-hidden" value="{{ $p['NOMBRE_PRODUCTO'] }}">
                                    <input type="hidden" name="productos[{{ $i }}][PRECIO]" class="precio-hidden" value="{{ $p['PRECIO'] }}">

                                </div>

                                @endforeach
                            </div>

                            <button type="button" id="agregar-producto" class="btn btn-outline-success mt-2">
                                <i class="fas fa-plus"></i> Agregar Producto
                            </button>
                        </div>

                        {{-- IGV --}}
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" id="incluirIGV" {{ $venta->IGV > 0 ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="incluirIGV">Incluir IGV (18%)</label>
                        </div>

                        {{-- Totales --}}
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Subtotal</label>
                                <input type="number" name="SUBTOTAL" id="SUBTOTAL" class="form-control shadow-sm" value="{{ $venta->SUBTOTAL }}" readonly>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">IGV</label>
                                <input type="number" name="IGV" id="IGV" class="form-control shadow-sm bg-light" value="{{ $venta->IGV }}" readonly>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Total</label>
                                <input type="number" name="TOTAL" id="TOTAL" class="form-control shadow-sm bg-light fw-bold" value="{{ $venta->TOTAL }}" readonly>
                            </div>
                        </div>

                        {{-- Tipo de venta --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Tipo de Venta</label>
                            <select name="ID_TIPO_VENTA" id="ID_TIPO_VENTA" class="form-select form-select-lg shadow-sm" required>
                                <option value="">Seleccione un tipo</option>
                                @foreach($tiposVenta as $tipoVenta)
                                    <option value="{{ $tipoVenta->ID_TIPO_VENTA }}" {{ $tipoVenta->ID_TIPO_VENTA == $venta->ID_TIPO_VENTA ? 'selected' : '' }}>
                                        {{ $tipoVenta->TIPO }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Pago --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Método de Pago</label>
                            <select name="ID_PAGO" class="form-select form-select-lg shadow-sm" required>
                                <option value="">Seleccione un método</option>
                                @foreach($metodosPago as $metodo)
                                    <option value="{{ $metodo->ID_PAGO }}" {{ $metodo->ID_PAGO == $venta->ID_PAGO ? 'selected' : '' }}>
                                        {{ $metodo->TIPO_PAGO }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Documento --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Tipo de Documento</label>
                            <select name="ID_DOCUMENTO" class="form-select form-select-lg shadow-sm" required>
                                <option value="">Seleccione un tipo</option>
                                @foreach($tiposDocumento as $tipo)
                                    <option value="{{ $tipo->ID_DOCUMENTO }}" {{ $tipo->ID_DOCUMENTO == $venta->ID_DOCUMENTO ? 'selected' : '' }}>
                                        {{ $tipo->TIPO }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Registrado por --}}
                        <input type="hidden" name="REGISTRADO_POR" value="{{ session('admin_usuario') ?? 'Desconocido' }}">

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Registrado por</label>
                            <input type="text" class="form-control form-control-lg shadow-sm bg-light"
                                value="{{ session('admin_usuario') ?? 'Desconocido' }}" readonly>
                        </div>

                        {{-- Botones --}}
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary me-2 px-4">Cancelar</a>
                            <button type="submit" class="btn btn-primary px-4">Actualizar venta</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- SCRIPT COMPLETO --}}
<script>
document.addEventListener("DOMContentLoaded", function() {

    const clienteSelect = document.getElementById("ID_CLIENTE");
    const productosContainer = document.getElementById("productos-container");
    const btnAgregar = document.getElementById("agregar-producto");
    const incluirIGV = document.getElementById("incluirIGV");
    let index = {{ count(json_decode($venta->PRODUCTOS, true)) }};

    // Asignar nombres/apellidos
    clienteSelect.addEventListener("change", function() {
        const o = this.options[this.selectedIndex];
        document.getElementById("NOMBRES_CLIENTE").value = o.dataset.nombres || '';
        document.getElementById("APELLIDOS_CLIENTE").value = o.dataset.apellidos || '';
    });

    // Agregar producto
    btnAgregar.addEventListener("click", function() {
        const base = productosContainer.firstElementChild.cloneNode(true);

        base.querySelectorAll("input, select").forEach(el => {
            el.name = el.name.replace(/\[\d+\]/, "[" + index + "]");
            if (el.classList.contains("cantidad-input")) el.value = 1;
            if (el.classList.contains("precio-input") || el.classList.contains("total-input")) el.value = "";
            if (el.type === "hidden") el.value = "";
            if (el.tagName === "SELECT") el.selectedIndex = 0;
        });

        productosContainer.appendChild(base);
        index++;
        calcularTotales();
    });

    // Eliminar
    productosContainer.addEventListener("click", e => {
        if (e.target.closest(".eliminar-producto") && productosContainer.children.length > 1) {
            e.target.closest(".producto-item").remove();
            calcularTotales();
        }
    });

    // Cambio de valores
    productosContainer.addEventListener("change", function(e) {
        const fila = e.target.closest(".producto-item");
        actualizarFila(fila);
    });

    document.addEventListener("input", function(e) {
        if (e.target.classList.contains("cantidad-input")) {
            actualizarFila(e.target.closest(".producto-item"));
        }
    });

    function actualizarFila(fila) {
        const productoSelect = fila.querySelector(".producto-select");
        const cantidadInput = fila.querySelector(".cantidad-input");
        const precioInput   = fila.querySelector(".precio-input");
        const totalInput    = fila.querySelector(".total-input");
        const nombreHidden  = fila.querySelector(".nombre-producto-hidden");
        const precioHidden  = fila.querySelector(".precio-hidden");
        const tipoSelect    = fila.querySelector(".tipo-select");

        if (!productoSelect.value) return;

        const opt = productoSelect.options[productoSelect.selectedIndex];
        let precio = opt.dataset.precio_menor;

        precioInput.value = precio;
        precioHidden.value = precio;
        nombreHidden.value = opt.dataset.nombre;

        totalInput.value = (precio * cantidadInput.value).toFixed(2);

        calcularTotales();
    }

    function calcularTotales() {
        let subtotal = 0;

        document.querySelectorAll(".total-input").forEach(t => {
            subtotal += parseFloat(t.value) || 0;
        });

        const igv = incluirIGV.checked ? subtotal * 0.18 : 0;
        const total = subtotal + igv;

        document.getElementById("SUBTOTAL").value = subtotal.toFixed(2);
        document.getElementById("IGV").value = igv.toFixed(2);
        document.getElementById("TOTAL").value = total.toFixed(2);
    }

    calcularTotales();

});
</script>

@endsection
