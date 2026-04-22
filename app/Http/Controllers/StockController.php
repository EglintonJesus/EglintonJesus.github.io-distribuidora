<?php

namespace App\Http\Controllers;

use App\Models\StockModel;
use App\Models\ProductosModel;
use App\Models\PresentacionesModel;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * ============================================================
     *  📌 LISTAR STOCK
     * ============================================================
     */
    public function index()
    {
        // Crear registro de stock solo si el producto NO lo tiene
        $productos = ProductosModel::with('presentacion')->get();

        foreach ($productos as $p) {

            StockModel::firstOrCreate(
                ['ID_PRODUCTO' => $p->ID_PRODUCTO],
                [
                    'ID_PRESENTACION' => $p->ID_PRESENTACION,  
                    'UNIDADES_POR_PRESENTACION' => $p->presentacion->UNIDADES ?? 1,

                    // JALAMOS stock desde productos
                    'CANTIDAD_UNIDADES' => $p->STOCK_UNIDADES,
                    'CANTIDAD_PAQUETES' => $p->STOCK_PAQUETES
                ]
            );
        }

        // Cargar stock con todas las relaciones
        $stock = StockModel::with([
            'producto.categoria',
            'producto.marca',
            'producto.proveedor',
            'presentacion'
        ])->get();

        // Datos del gráfico
        $labels = $stock->map(fn($i) => $i->producto->NOMBRE_PRODUCTO ?? 'SIN NOMBRE');
        $totales = $stock->map(fn($i) => $i->stock_total);

        return view('stock.index', compact('stock', 'labels', 'totales'));
    }

    /**
     * ============================================================
     *  📌 FORMULARIO CREAR
     * ============================================================
     */
    public function create()
    {
        return view('stock.create', [
            'productos' => ProductosModel::all(),
            'presentaciones' => PresentacionesModel::all()
        ]);
    }

    /**
     * ============================================================
     *  📌 GUARDAR (Crea stock manualmente si es necesario)
     * ============================================================
     */
    public function store(Request $request)
    {
        $request->validate([
            'ID_PRODUCTO' => 'required|unique:STOCK_DETALLADO,ID_PRODUCTO|exists:PRODUCTOS,ID_PRODUCTO',
            'ID_PRESENTACION' => 'required|exists:PRESENTACIONES,ID_PRESENTACION'
        ]);

        $producto = ProductosModel::find($request->ID_PRODUCTO);
        $presentacion = PresentacionesModel::find($request->ID_PRESENTACION);

        StockModel::create([
            'ID_PRODUCTO' => $request->ID_PRODUCTO,
            'ID_PRESENTACION' => $request->ID_PRESENTACION,

            // Valores automáticos desde producto y presentación
            'UNIDADES_POR_PRESENTACION' => $presentacion->UNIDADES ?? 1,
            'CANTIDAD_PAQUETES' => $producto->STOCK_PAQUETES,
            'CANTIDAD_UNIDADES' => $producto->STOCK_UNIDADES,
        ]);

        return redirect()->route('stock.index')->with('success', 'Stock registrado correctamente.');
    }

    /**
     * ============================================================
     *  📌 DETALLE
     * ============================================================
     */
    public function show($id)
    {
        $item = StockModel::with([
            'producto.categoria',
            'producto.marca',
            'producto.proveedor',
            'presentacion'
        ])->findOrFail($id);

        return view('stock.show', compact('item'));
    }

    /**
     * ============================================================
     *  📌 FORMULARIO EDITAR
     * ============================================================
     */
    public function edit($id)
    {
        return view('stock.edit', [
            'item' => StockModel::findOrFail($id),
            'presentaciones' => PresentacionesModel::all(),
        ]);
    }

    /**
     * ============================================================
     *  📌 ACTUALIZAR STOCK
     * ============================================================
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'ID_PRESENTACION' => 'required|exists:PRESENTACIONES,ID_PRESENTACION',
            'CANTIDAD_PAQUETES' => 'nullable|numeric|min:0',
            'CANTIDAD_UNIDADES' => 'nullable|numeric|min:0'
        ]);

        $presentacion = PresentacionesModel::find($request->ID_PRESENTACION);

        $stock = StockModel::findOrFail($id);

        $stock->update([
            'ID_PRESENTACION' => $request->ID_PRESENTACION,
            'UNIDADES_POR_PRESENTACION' => $presentacion->UNIDADES ?? 1,

            // Edición directa del stock
            'CANTIDAD_PAQUETES' => $request->CANTIDAD_PAQUETES ?? 0,
            'CANTIDAD_UNIDADES' => $request->CANTIDAD_UNIDADES ?? 0
        ]);

        return redirect()->route('stock.index')->with('success', 'Stock actualizado correctamente.');
    }

    /**
     * ============================================================
     *  📌 ELIMINAR
     * ============================================================
     */
    public function destroy($id)
    {
        StockModel::findOrFail($id)->delete();
        return redirect()->route('stock.index')->with('success', 'Stock eliminado correctamente.');
    }
}
