@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12 col-lg-10">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0"><i class="fas fa-cart-plus me-2"></i> Registrar Nueva Venta</h4>
                </div>

                <div class="card-body p-4">
                    {{-- ⚠️ Errores --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm">
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ strtoupper($error) }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('ventas.store') }}" method="POST" class="mt-3">
                        @csrf

                        {{-- Cliente --}}
                        <div class="mb-4">
                            <label for="ID_CLIENTE" class="form-label fw-semibold">Cliente</label>
                            <select name="ID_CLIENTE" id="ID_CLIENTE" class="form-select form-select-lg shadow-sm" required>
                                <option value="">Seleccione un cliente</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->ID_CLIENTE }}"
                                        data-nombres="{{ $cliente->NOMBRES }}"
                                        data-apellidos="{{ $cliente->APELLIDOS }}">
                                        {{ $cliente->NOMBRES }} {{ $cliente->APELLIDOS }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <input type="hidden" name="NOMBRES_CLIENTE" id="NOMBRES_CLIENTE">
                        <input type="hidden" name="APELLIDOS_CLIENTE" id="APELLIDOS_CLIENTE">

                        {{-- Productos --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Productos</label>

                            <div id="productos-container">
                                <div class="producto-item row g-3 align-items-end mb-3">

                                    <div class="col-md-3">
                                        <label class="form-label">Producto</label>
                                        <select name="productos[0][ID_PRODUCTO]" class="form-select shadow-sm producto-select" required>
                                            <option value="">Seleccione un producto</option>
                                            @foreach($productos as $producto)
                                                <option value="{{ $producto->ID_PRODUCTO }}">{{ $producto->NOMBRE_PRODUCTO }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Cantidad</label>
                                        <input type="number" name="productos[0][CANTIDAD]" class="form-control shadow-sm cantidad-input" min="1" value="1" required>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Tipo</label>
                                        <select name="productos[0][TIPO]" class="form-select tipo-select" required>
                                            <option value="">Seleccione</option>
                                            <option value="unidad">Unidad</option>
                                            <option value="paquete">Paquete</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Precio Unitario</label>
                                        <input type="number" class="form-control shadow-sm precio-input" readonly>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Total</label>
                                        <input type="number" class="form-control shadow-sm total-input" readonly>
                                    </div>

                                    <div class="col-md-1 text-center">
                                        <button type="button" class="btn btn-danger btn-sm eliminar-producto">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>

                                    {{-- Inputs ocultos requeridos por el controller --}}
                                    <input type="hidden" name="productos[0][NOMBRE_PRODUCTO]" class="nombre-producto-hidden">
                                    <input type="hidden" name="productos[0][PRECIO]" class="precio-hidden">

                                </div>
                            </div>

                            <button type="button" id="agregar-producto" class="btn btn-outline-success mt-2">
                                <i class="fas fa-plus"></i> Agregar Producto
                            </button>
                        </div>

                        {{-- IGV --}}
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" id="incluirIGV" checked>
                            <label class="form-check-label fw-semibold" for="incluirIGV">Incluir IGV (18%)</label>
                        </div>

                        {{-- Totales --}}
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Subtotal</label>
                                <input type="number" name="SUBTOTAL" id="SUBTOTAL" class="form-control shadow-sm" readonly>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">IGV</label>
                                <input type="number" name="IGV" id="IGV" class="form-control shadow-sm bg-light" readonly>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-semibold">Total</label>
                                <input type="number" name="TOTAL" id="TOTAL" class="form-control shadow-sm bg-light fw-bold" readonly>
                            </div>
                        </div>

                        {{-- Tipo de venta --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Tipo de Venta</label>
                            <select name="ID_TIPO_VENTA" id="ID_TIPO_VENTA" class="form-select form-select-lg shadow-sm" required>
                                <option value="">Seleccione un tipo</option>
                                @foreach($tiposVenta as $tipoVenta)
                                    <option value="{{ $tipoVenta->ID_TIPO_VENTA }}">{{ $tipoVenta->TIPO }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Pago --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Método de Pago</label>
                            <select name="ID_PAGO" class="form-select form-select-lg shadow-sm" required>
                                <option value="">Seleccione un método</option>
                                @foreach($metodosPago as $metodo)
                                    <option value="{{ $metodo->ID_PAGO }}">{{ $metodo->TIPO_PAGO }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Documento --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Tipo de Documento</label>
                            <select name="ID_DOCUMENTO" class="form-select form-select-lg shadow-sm" required>
                                <option value="">Seleccione un tipo</option>
                                @foreach($tiposDocumento as $tipo)
                                    <option value="{{ $tipo->ID_DOCUMENTO }}">{{ $tipo->TIPO }}</option>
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
                            <button type="submit" class="btn btn-primary px-4">Guardar venta</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function() {

    const clienteSelect = document.getElementById("ID_CLIENTE");
    const productosContainer = document.getElementById("productos-container");
    const btnAgregar = document.getElementById("agregar-producto");
    const tipoVentaSelect = document.getElementById("ID_TIPO_VENTA");
    const incluirIGV = document.getElementById("incluirIGV");
    let index = 1;

    // Asignar nombres/apellidos al seleccionar cliente
    clienteSelect.addEventListener("change", function() {
        const o = this.options[this.selectedIndex];
        document.getElementById("NOMBRES_CLIENTE").value = o.dataset.nombres || '';
        document.getElementById("APELLIDOS_CLIENTE").value = o.dataset.apellidos || '';
    });

    // Agregar nueva fila de producto (clonando)
    btnAgregar.addEventListener("click", function() {
        const nuevo = productosContainer.firstElementChild.cloneNode(true);

        // Resetear valores y renombrar indices [0] => [index]
        nuevo.querySelectorAll("input, select").forEach(el => {
            if (el.name && el.name.includes("[0]")) {
                el.name = el.name.replace("[0]", "[" + index + "]");
            }
            // valores por defecto
            if (el.classList.contains("cantidad-input")) el.value = 1;
            else if (el.classList.contains("precio-input") || el.classList.contains("total-input")) el.value = '';
            else if (el.tagName === "INPUT") {
                // hidden inputs reset
                if (el.type === 'hidden') el.value = '';
                else el.value = '';
            }
            if (el.tagName === "SELECT") el.selectedIndex = 0;
        });

        // Limpiar dataset en nuevo item (importantísimo para precios)
        nuevo.removeAttribute('data-precio_menor');
        nuevo.removeAttribute('data-precio_mayor');
        nuevo.removeAttribute('data-nombre');

        productosContainer.appendChild(nuevo);
        index++;
    });

    // Delegación: eliminar fila
    productosContainer.addEventListener("click", e => {
        if (e.target.closest(".eliminar-producto") && productosContainer.children.length > 1) {
            e.target.closest(".producto-item").remove();
            calcularTotales();
        }
    });

    // Delegación: manejo de cambios en selects/inputs dentro de cada fila
    productosContainer.addEventListener("change", async e => {
        const target = e.target;

        // Si cambió el producto: pedir precios y setear según el tipo seleccionado en la misma fila
        if (target.classList.contains("producto-select")) {
            const item = target.closest(".producto-item");
            const id = target.value;
            if (!id) {
                // limpiar fila si no hay producto seleccionado
                item.querySelector(".precio-input").value = '';
                item.querySelector(".precio-hidden").value = '';
                item.querySelector(".nombre-producto-hidden").value = '';
                item.dataset.precio_menor = '';
                item.dataset.precio_mayor = '';
                item.dataset.nombre = '';
                calcularTotales();
                return;
            }

            try {
                const res = await fetch(`/ventas/obtener-datos-producto/${id}`);
                const data = await res.json();

                if (data.error) {
                    alert(data.error);
                    return;
                }

                // Guardar precios y nombre en dataset del item para uso posterior
                item.dataset.precio_menor = data.precio_menor;
                item.dataset.precio_mayor = data.precio_mayor;
                item.dataset.nombre = data.nombre;

                // Obtener tipo de la fila (unidad/paquete)
                const tipoSelect = item.querySelector(".tipo-select");
                const tipo = (tipoSelect && tipoSelect.value) ? tipoSelect.value : 'unidad';

                // Elegir precio segun tipo
                const precio = (tipo === 'paquete') ? parseFloat(data.precio_mayor) : parseFloat(data.precio_menor);

                item.querySelector(".precio-input").value = isNaN(precio) ? '' : precio.toFixed(2);
                item.querySelector(".precio-hidden").value = isNaN(precio) ? '' : precio.toFixed(2);
                item.querySelector(".nombre-producto-hidden").value = data.nombre || '';

                calcularTotales();
            } catch (err) {
                console.error('Error al obtener datos del producto', err);
            }
        }

        // Si cambió el tipo (unidad/paquete) dentro de la fila -> actualizar precio y totales
        if (target.classList.contains("tipo-select")) {
            const item = target.closest(".producto-item");
            // obtener precios almacenados en dataset
            const precioMenor = parseFloat(item.dataset.precio_menor) || 0;
            const precioMayor = parseFloat(item.dataset.precio_mayor) || 0;
            const tipo = target.value;

            const precio = (tipo === 'paquete') ? precioMayor : precioMenor;

            item.querySelector(".precio-input").value = isNaN(precio) ? '' : precio.toFixed(2);
            item.querySelector(".precio-hidden").value = isNaN(precio) ? '' : precio.toFixed(2);

            calcularTotales();
        }
    });

    // Delegación: recalcular al cambiar cantidad en cualquier fila
    productosContainer.addEventListener("input", e => {
        if (e.target.classList.contains("cantidad-input")) {
            calcularTotales();
        }
    });

    // Recalcular si cambian opciones globales
    tipoVentaSelect.addEventListener("change", () => {
        // Si quieres que el tipo de venta global afecte precios, implementar aquí.
        // Por ahora dejamos que cada fila se rija por su TIPO (unidad/paquete).
        calcularTotales();
    });
    incluirIGV.addEventListener("change", calcularTotales);

    // Función que recorre filas y calcula totales
    function calcularTotales() {
        let subtotal = 0;

        productosContainer.querySelectorAll(".producto-item").forEach(item => {
            const cantidad = parseFloat(item.querySelector(".cantidad-input").value) || 0;
            const precio = parseFloat(item.querySelector(".precio-input").value) || 0;

            const total = cantidad * precio;
            item.querySelector(".total-input").value = total.toFixed(2);

            // Actualizar hidden precio y nombre por si no están actualizados
            const nombreHidden = item.querySelector(".nombre-producto-hidden");
            if ((!nombreHidden || !nombreHidden.value) && item.dataset.nombre) {
                if (nombreHidden) nombreHidden.value = item.dataset.nombre;
            }
            const precioHidden = item.querySelector(".precio-hidden");
            if (precioHidden) precioHidden.value = isNaN(precio) ? '' : precio.toFixed(2);

            subtotal += total;
        });

        const igv = incluirIGV.checked ? +(subtotal * 0.18) : 0;
        const total = subtotal + igv;

        document.getElementById("SUBTOTAL").value = subtotal.toFixed(2);
        document.getElementById("IGV").value = igv.toFixed(2);
        document.getElementById("TOTAL").value = total.toFixed(2);
    }

    // Inicializar: si la fila tiene producto seleccionado por defecto (rara vez)...
    // Recalcular cada X ms al principio para asegurar valores iniciales correctos (opcional)
    // calcularTotales();

});
</script>

<style>
.card { border-radius: 18px; }
.btn { transition: all 0.25s ease-in-out; }
.btn:hover { transform: translateY(-2px) scale(1.05); }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
@endsection
