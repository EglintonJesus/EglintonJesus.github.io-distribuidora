<?php

namespace App\Http\Controllers;

use App\Models\ProductosModel;
use App\Models\CategoriasModel;
use App\Models\PresentacionesModel;
use App\Models\MarcasModel;
use App\Models\ProveedoresModel;
use Illuminate\Http\Request;

class ProductosController extends Controller
{
    /**
     * Mostrar listado de productos con búsqueda.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $productos = ProductosModel::with(['categoria', 'presentacion', 'marca', 'proveedor'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('NOMBRE_PRODUCTO', 'like', "%{$search}%")
                        ->orWhereHas('categoria', function ($q) use ($search) {
                            $q->where('NOMBRE_CATEGORIA', 'like', "%{$search}%");
                        })
                        ->orWhereHas('marca', function ($q) use ($search) {
                            $q->where('NOMBRE_MARCA', 'like', "%{$search}%");
                        })
                        ->orWhereHas('proveedor', function ($q) use ($search) {
                            $q->where('NOMBRE_PROVEEDOR', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('NOMBRE_PRODUCTO', 'asc')
            ->get();

        return view('productos.index', compact('productos'));
    }

    /**
     * Mostrar formulario de creación de producto.
     */
    public function create()
    {
        return view('productos.create', [
            'categorias' => CategoriasModel::all(),
            'presentaciones' => PresentacionesModel::all(),
            'marcas' => MarcasModel::all(),
            'proveedores' => ProveedoresModel::all(),
        ]);
    }

    /**
     * Guardar un nuevo producto.
     */
    public function store(Request $request)
    {
        $request->validate([
            'NOMBRE_PRODUCTO'      => 'required|string|max:255',
            'DESCRIPCION'          => 'nullable|string|max:500',
            'PRECIO_MAYOR'         => 'required|numeric|min:0',
            'PRECIO_MENOR'         => 'required|numeric|min:0',
            'STOCK_UNIDADES'       => 'required|integer|min:0',
            'STOCK_PAQUETES'       => 'required|integer|min:0',
            'ID_CATEGORIA'         => 'required|exists:CATEGORIAS,ID_CATEGORIA',
        ]);

        // Crear nuevas relaciones si el usuario escribe texto
        if ($request->filled('NUEVA_MARCA')) {
            $marca = MarcasModel::firstOrCreate([
                'NOMBRE_MARCA' => ucfirst(trim($request->NUEVA_MARCA))
            ]);
            $request->merge(['ID_MARCA' => $marca->ID_MARCA]);
        }

        if ($request->filled('NUEVO_PROVEEDOR')) {
            $proveedor = ProveedoresModel::firstOrCreate([
                'NOMBRE_PROVEEDOR' => ucfirst(trim($request->NUEVO_PROVEEDOR))
            ]);
            $request->merge(['ID_PROVEEDOR' => $proveedor->ID_PROVEEDOR]);
        }

        if ($request->filled('NUEVA_PRESENTACION')) {
            $presentacion = PresentacionesModel::firstOrCreate([
                'NOMBRE_PRESENTACION' => ucfirst(trim($request->NUEVA_PRESENTACION))
            ]);
            $request->merge(['ID_PRESENTACION' => $presentacion->ID_PRESENTACION]);
        }

        // Validar relaciones
        $request->validate([
            'ID_PRESENTACION' => 'required|exists:PRESENTACIONES,ID_PRESENTACION',
            'ID_MARCA'        => 'required|exists:MARCAS,ID_MARCA',
            'ID_PROVEEDOR'    => 'required|exists:PROVEEDORES,ID_PROVEEDOR',
        ]);

        // Evitar duplicados
        $existe = ProductosModel::where('NOMBRE_PRODUCTO', $request->NOMBRE_PRODUCTO)
            ->where('ID_PRESENTACION', $request->ID_PRESENTACION)
            ->first();

        if ($existe) {
            return back()
                ->withErrors([
                    'NOMBRE_PRODUCTO' => '⚠️ Ya existe un producto con ese nombre y presentación.'
                ])
                ->withInput();
        }

        // Crear producto
        ProductosModel::create($request->all());

        return redirect()->route('productos.index')
            ->with('success', '✅ Producto creado correctamente.');
    }

    /**
     * Mostrar un producto.
     */
    public function show($id)
    {
        $producto = ProductosModel::with([
            'categoria', 'presentacion', 'marca', 'proveedor'
        ])->findOrFail($id);

        return view('productos.show', compact('producto'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit($id)
    {
        return view('productos.edit', [
            'producto' => ProductosModel::findOrFail($id),
            'categorias' => CategoriasModel::all(),
            'presentaciones' => PresentacionesModel::all(),
            'marcas' => MarcasModel::all(),
            'proveedores' => ProveedoresModel::all(),
        ]);
    }

    /**
     * Actualizar un producto.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'NOMBRE_PRODUCTO'      => 'required|string|max:255',
            'DESCRIPCION'          => 'nullable|string|max:500',
            'PRECIO_MAYOR'         => 'required|numeric|min:0',
            'PRECIO_MENOR'         => 'required|numeric|min:0',
            'STOCK_UNIDADES'       => 'required|integer|min:0',
            'STOCK_PAQUETES'       => 'required|integer|min:0',
            'ID_CATEGORIA'         => 'required|exists:CATEGORIAS,ID_CATEGORIA',
        ]);

        // Crear nuevas relaciones
        if ($request->filled('NUEVA_MARCA')) {
            $marca = MarcasModel::firstOrCreate([
                'NOMBRE_MARCA' => ucfirst(trim($request->NUEVA_MARCA))
            ]);
            $request->merge(['ID_MARCA' => $marca->ID_MARCA]);
        }

        if ($request->filled('NUEVO_PROVEEDOR')) {
            $proveedor = ProveedoresModel::firstOrCreate([
                'NOMBRE_PROVEEDOR' => ucfirst(trim($request->NUEVO_PROVEEDOR))
            ]);
            $request->merge(['ID_PROVEEDOR' => $proveedor->ID_PROVEEDOR]);
        }

        if ($request->filled('NUEVA_PRESENTACION')) {
            $presentacion = PresentacionesModel::firstOrCreate([
                'NOMBRE_PRESENTACION' => ucfirst(trim($request->NUEVA_PRESENTACION))
            ]);
            $request->merge(['ID_PRESENTACION' => $presentacion->ID_PRESENTACION]);
        }

        // Validar relaciones
        $request->validate([
            'ID_PRESENTACION' => 'required|exists:PRESENTACIONES,ID_PRESENTACION',
            'ID_MARCA'        => 'required|exists:MARCAS,ID_MARCA',
            'ID_PROVEEDOR'    => 'required|exists:PROVEEDORES,ID_PROVEEDOR',
        ]);

        $producto = ProductosModel::findOrFail($id);

        // Evitar duplicado
        $duplicado = ProductosModel::where('NOMBRE_PRODUCTO', $request->NOMBRE_PRODUCTO)
            ->where('ID_PRESENTACION', $request->ID_PRESENTACION)
            ->where('ID_PRODUCTO', '!=', $id)
            ->first();

        if ($duplicado) {
            return back()
                ->withErrors([
                    'NOMBRE_PRODUCTO' => '⚠️ Ya existe otro producto con ese nombre y presentación.'
                ])
                ->withInput();
        }

        // Actualizar
        $producto->update($request->all());

        return redirect()->route('productos.index')
            ->with('success', '✅ Producto actualizado correctamente.');
    }

    /**
     * Eliminar un producto.
     */
    public function destroy($id)
    {
        $producto = ProductosModel::findOrFail($id);
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', '🗑️ Producto eliminado correctamente.');
    }
}
