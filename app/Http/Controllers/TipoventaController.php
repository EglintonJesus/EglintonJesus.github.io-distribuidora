<?php

namespace App\Http\Controllers;

use App\Models\TipoventaModel;
use Illuminate\Http\Request;

class TipoventaController extends Controller
{
    // ✅ Mostrar listado de tipos de venta con búsqueda
    public function index(Request $request)
    {
        $search = $request->input('search');

        $tiposVenta = TipoventaModel::when($search, function ($query, $search) {
            return $query->where('ID_TIPO_VENTA', 'like', "%{$search}%")
                         ->orWhere('TIPO', 'like', "%{$search}%");
        })->get();

        return view('tipoventa.index', compact('tiposVenta'));
    }

    // Mostrar formulario para crear un tipo de venta
    public function create()
    {
        return view('tipoventa.create');
    }

    // Guardar nuevo tipo de venta en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'TIPO' => 'required|string|max:50',
        ]);

        TipoventaModel::create($request->all());

        return redirect()->route('tipoventa.index')
                         ->with('success', 'Tipo de venta creado correctamente');
    }

    // Mostrar un tipo de venta específico
    public function show($id)
    {
        $tipoVenta = TipoventaModel::findOrFail($id);
        return view('tipoventa.show', compact('tipoVenta'));
    }

    // Mostrar formulario para editar tipo de venta
    public function edit($id)
    {
        $tipoVenta = TipoventaModel::findOrFail($id);
        return view('tipoventa.edit', compact('tipoVenta'));
    }

    // Actualizar el tipo de venta en la base de datos
    public function update(Request $request, $id)
    {
        $request->validate([
            'TIPO' => 'required|string|max:50',
        ]);

        $tipoVenta = TipoventaModel::findOrFail($id);
        $tipoVenta->update($request->all());

        return redirect()->route('tipoventa.index')
                         ->with('success', 'Tipo de venta actualizado correctamente');
    }

    // Eliminar un tipo de venta
    public function destroy($id)
    {
        $tipoVenta = TipoventaModel::findOrFail($id);
        $tipoVenta->delete();

        return redirect()->route('tipoventa.index')
                         ->with('success', 'Tipo de venta eliminado correctamente');
    }
}
    