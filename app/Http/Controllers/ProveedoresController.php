<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProveedoresModel;

class ProveedoresController extends Controller
{
    // Mostrar listado de proveedores
    public function index(Request $request)
{
    $search = $request->input('search');

    $proveedores = ProveedoresModel::when($search, function ($query, $search) {
        return $query->where('ID_PROVEEDOR', 'like', "%{$search}%")
                     ->orWhere('NOMBRE_PROVEEDOR', 'like', "%{$search}%")
                     ->orWhere('TELEFONO', 'like', "%{$search}%")
                     ->orWhere('DIRECCION', 'like', "%{$search}%");
    })->get();

    return view('proveedores.index', compact('proveedores'));
}


    // Mostrar formulario para crear proveedor
    public function create()
    {
        return view('proveedores.create');
    }

    // Guardar nuevo proveedor
    public function store(Request $request)
    {
        $request->validate([
            'NOMBRE_PROVEEDOR' => 'required|string|max:100',
            'TELEFONO' => 'nullable|string|max:20',
            'DIRECCION' => 'nullable|string',
        ]);

        ProveedoresModel::create($request->all());

        return redirect()->route('proveedores.index')
                         ->with('success', 'Proveedor creado correctamente');
    }

    // Mostrar un proveedor específico
    public function show($id)
    {
        $proveedor = ProveedoresModel::findOrFail($id);
        return view('proveedores.show', compact('proveedor'));
    }

    // Mostrar formulario para editar proveedor
    public function edit($id)
    {
        $proveedor = ProveedoresModel::findOrFail($id);
        return view('proveedores.edit', compact('proveedor'));
    }

    // Actualizar proveedor en la base de datos
    public function update(Request $request, $id)
    {
        $request->validate([
            'NOMBRE_PROVEEDOR' => 'required|string|max:100',
            'TELEFONO' => 'nullable|string|max:20',
            'DIRECCION' => 'nullable|string',
        ]);

        $proveedor = ProveedoresModel::findOrFail($id);
        $proveedor->update($request->all());

        return redirect()->route('proveedores.index')
                         ->with('success', 'Proveedor actualizado correctamente');
    }

    // Eliminar proveedor
    public function destroy($id)
    {
        $proveedor = ProveedoresModel::findOrFail($id);
        $proveedor->delete();

        return redirect()->route('proveedores.index')
                         ->with('success', 'Proveedor eliminado correctamente');
    }
}
