<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MarcasModel;

class MarcasController extends Controller
{
    // Mostrar listado de marcas
    public function index(Request $request)
{
    $search = $request->input('search');

    $marcas = \App\Models\MarcasModel::when($search, function ($query, $search) {
        $query->where('ID_MARCA', 'like', "%{$search}%")
              ->orWhere('NOMBRE_MARCA', 'like', "%{$search}%");
    })->get();

    return view('marcas.index', compact('marcas'));
}


    // Mostrar formulario para crear una nueva marca
    public function create()
    {
        return view('marcas.create');
    }

    // Guardar nueva marca en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'NOMBRE_MARCA' => 'required|string|max:100',
        ]);

        MarcasModel::create($request->all());

        return redirect()->route('marcas.index')
                         ->with('success', 'Marca registrada correctamente');
    }

    // Mostrar los detalles de una marca específica
    public function show($id)
    {
        $marca = MarcasModel::findOrFail($id);
        return view('marcas.show', compact('marca'));
    }

    // Mostrar formulario para editar una marca
    public function edit($id)
    {
        $marca = MarcasModel::findOrFail($id);
        return view('marcas.edit', compact('marca'));
    }

    // Actualizar una marca en la base de datos
    public function update(Request $request, $id)
    {
        $request->validate([
            'NOMBRE_MARCA' => 'required|string|max:100',
        ]);

        $marca = MarcasModel::findOrFail($id);
        $marca->update($request->all());

        return redirect()->route('marcas.index')
                         ->with('success', 'Marca actualizada correctamente');
    }

    // Eliminar una marca
    public function destroy($id)
    {
        $marca = MarcasModel::findOrFail($id);
        $marca->delete();

        return redirect()->route('marcas.index')
                         ->with('success', 'Marca eliminada correctamente');
    }
}
