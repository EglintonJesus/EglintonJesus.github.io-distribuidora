<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VentasModel;
use App\Models\ClientesModel;
use App\Models\ProductosModel;
use App\Models\MetodospagoModel;
use App\Models\TipodocumentoModel;
use App\Models\TipoventaModel;
use Illuminate\Support\Facades\DB;

class VentasController extends Controller
{
    public function index(Request $request)
    {
        $query = VentasModel::orderByDesc('ID_VENTA');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('NOMBRES_CLIENTE', 'LIKE', "%$search%")
                  ->orWhere('APELLIDOS_CLIENTE', 'LIKE', "%$search%")
                  ->orWhere('REGISTRADO_POR', 'LIKE', "%$search%");
            });
        }

        if ($request->filled('fecha')) {
            $query->whereDate('FECHA_VENTA', $request->fecha);
        }

        $ventas = $query->paginate(10);

        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        return view('ventas.create', [
            'clientes'        => ClientesModel::all(),
            'productos'       => ProductosModel::all(),
            'tiposVenta'      => TipoventaModel::all(),
            'metodosPago'     => MetodospagoModel::all(),
            'tiposDocumento'  => TipodocumentoModel::all()
        ]);
    }

    public function obtenerDatosProducto($id)
    {
        $producto = ProductosModel::find($id);

        if (!$producto) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }

        return response()->json([
            'id' => $producto->ID_PRODUCTO,
            'nombre' => $producto->NOMBRE_PRODUCTO,
            'precio_mayor'        => $producto->PRECIO_MAYOR,
            'precio_menor'        => $producto->PRECIO_MENOR,
            'stock_unidades'      => $producto->STOCK_UNIDADES,
            'stock_paquetes'      => $producto->STOCK_PAQUETES
        ]);
    }

    public function store(Request $request)
    {
        $this->validateVenta($request);

        DB::beginTransaction();

        try {
            $venta = VentasModel::create([
                'ID_CLIENTE'       => $request->ID_CLIENTE,
                'NOMBRES_CLIENTE'  => $request->NOMBRES_CLIENTE,
                'APELLIDOS_CLIENTE'=> $request->APELLIDOS_CLIENTE,
                'PRODUCTOS'        => json_encode($request->productos, JSON_UNESCAPED_UNICODE),
                'SUBTOTAL'         => $request->SUBTOTAL,
                'IGV'              => $request->IGV,
                'TOTAL'            => $request->TOTAL,
                'ID_PAGO'          => $request->ID_PAGO,
                'ID_DOCUMENTO'     => $request->ID_DOCUMENTO,
                'ID_TIPO_VENTA'    => $request->ID_TIPO_VENTA,
                'REGISTRADO_POR'   => session('admin_usuario') ?? 'Desconocido',
                'FECHA_VENTA'      => now(),
            ]);

            $this->ajustarStock($request->productos, 'restar');

            DB::commit();
            return redirect()->route('ventas.index')->with('success', 'Venta registrada correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $venta = VentasModel::findOrFail($id);
        $productos = json_decode($venta->PRODUCTOS, true);

        return view('ventas.show', compact('venta', 'productos'));
    }

    public function edit($id)
    {
        $venta = VentasModel::findOrFail($id);

        return view('ventas.edit', [
            'venta'            => $venta,
            'clientes'         => ClientesModel::all(),
            'productos'        => ProductosModel::all(),
            'tiposVenta'       => TipoventaModel::all(),
            'metodosPago'      => MetodospagoModel::all(),
            'tiposDocumento'   => TipodocumentoModel::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->validateVenta($request);

        DB::beginTransaction();

        try {
            $venta = VentasModel::findOrFail($id);

            $productosPrevios = json_decode($venta->PRODUCTOS, true);
            $this->ajustarStock($productosPrevios, 'sumar');

            $venta->update([
                'ID_CLIENTE'       => $request->ID_CLIENTE,
                'NOMBRES_CLIENTE'  => $request->NOMBRES_CLIENTE,
                'APELLIDOS_CLIENTE'=> $request->APELLIDOS_CLIENTE,
                'PRODUCTOS'        => json_encode($request->productos, JSON_UNESCAPED_UNICODE),
                'SUBTOTAL'         => $request->SUBTOTAL,
                'IGV'              => $request->IGV,
                'TOTAL'            => $request->TOTAL,
                'ID_PAGO'          => $request->ID_PAGO,
                'ID_DOCUMENTO'     => $request->ID_DOCUMENTO,
                'ID_TIPO_VENTA'    => $request->ID_TIPO_VENTA,
            ]);

            $this->ajustarStock($request->productos, 'restar');

            DB::commit();
            return redirect()->route('ventas.index')->with('success', 'Venta actualizada correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $venta = VentasModel::findOrFail($id);
            $productos = json_decode($venta->PRODUCTOS, true);

            $this->ajustarStock($productos, 'sumar');

            $venta->delete();

            DB::commit();
            return redirect()->route('ventas.index')->with('success', 'Venta eliminada correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    private function validateVenta(Request $request)
    {
        $request->validate([
            'ID_CLIENTE' => 'required|integer',
            'NOMBRES_CLIENTE' => 'required|string',
            'APELLIDOS_CLIENTE' => 'required|string',

            'productos' => 'required|array|min:1',
            'productos.*.ID_PRODUCTO'       => 'required|integer',
            'productos.*.NOMBRE_PRODUCTO'   => 'required|string',
            'productos.*.CANTIDAD'          => 'required|numeric|min:1',
            'productos.*.PRECIO'            => 'required|numeric|min:0',
            'productos.*.TIPO'              => 'required|string|in:unidad,paquete',

            'SUBTOTAL' => 'required|numeric|min:0',
            'IGV' => 'required|numeric|min:0',
            'TOTAL' => 'required|numeric|min:0',
            'ID_PAGO' => 'required|integer',
            'ID_DOCUMENTO' => 'required|integer',
            'ID_TIPO_VENTA' => 'required|integer',
        ]);
    }

    /**
     * Ajusta el stock ROMPIENDO PAQUETES AUTOMÁTICAMENTE
     */
    private function ajustarStock(array $items, string $accion)
    {
        foreach ($items as $p) {

            $producto = ProductosModel::find($p['ID_PRODUCTO']);
            if (!$producto) continue;

            $cantidad = intval($p['CANTIDAD']);
            $tipo = $p['TIPO'];

            // Detectar unidades por paquete (automático)
            $presentacion = strtolower($producto->presentacion->NOMBRE_PRESENTACION);

            $unidadesPorPaquete = 1;
            if (preg_match('/(\d+)/', $presentacion, $m)) {
                $unidadesPorPaquete = intval($m[1]);
            }

            if ($unidadesPorPaquete < 1) {
                $unidadesPorPaquete = 1;
            }

            // ============================
            // 🔵 VENTA EN UNIDADES
            // ============================
            if ($tipo === 'unidad') {

                if ($accion === 'restar') {

                    // Si no hay unidades suficientes -> romper paquetes
                    if ($producto->STOCK_UNIDADES < $cantidad) {
                        
                        $faltante = $cantidad - $producto->STOCK_UNIDADES;

                        $paquetesNecesarios = ceil($faltante / $unidadesPorPaquete);

                        if ($producto->STOCK_PAQUETES < $paquetesNecesarios) {
                            throw new \Exception(
                                "STOCK INSUFICIENTE DE UNIDADES para: {$producto->NOMBRE_PRODUCTO}"
                            );
                        }

                        // Romper paquetes
                        $producto->STOCK_PAQUETES -= $paquetesNecesarios;
                        $producto->STOCK_UNIDADES += ($paquetesNecesarios * $unidadesPorPaquete);
                    }

                    // Descontar unidades
                    $producto->STOCK_UNIDADES -= $cantidad;
                } 
                else { // SUMAR
                    $producto->STOCK_UNIDADES += $cantidad;
                }
            }

            // ============================
            // 🔵 VENTA EN PAQUETES
            // ============================
            if ($tipo === 'paquete') {

                if ($accion === 'restar') {

                    if ($producto->STOCK_PAQUETES < $cantidad) {
                        throw new \Exception(
                            "STOCK INSUFICIENTE DE PAQUETES para: {$producto->NOMBRE_PRODUCTO}"
                        );
                    }

                    $producto->STOCK_PAQUETES -= $cantidad;
                } 
                else { // SUMAR
                    $producto->STOCK_PAQUETES += $cantidad;
                }
            }

            $producto->save();
        }
    }
}
