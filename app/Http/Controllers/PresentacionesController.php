<?php

namespace App\Http\Controllers;

use App\Models\PresentacionesModel;
use Illuminate\Http\Request;

class PresentacionesController extends Controller
{
    /**
     * Mostrar listado de presentaciones con búsqueda
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $presentaciones = PresentacionesModel::when($search, function ($query, $search) {
            $query->where('ID_PRESENTACION', 'like', "%{$search}%")
                  ->orWhere('NOMBRE_PRESENTACION', 'like', "%{$search}%");
        })->get();

        return view('presentaciones.index', compact('presentaciones'));
    }

    /**
     * Formulario para crear presentación
     */
    public function create()
    {
        return view('presentaciones.create');
    }

    /**
     * Guardar nueva presentación
     */
    public function store(Request $request)
    {
        $request->validate([
            'NOMBRE_PRESENTACION' => 'required|string|max:100',
        ]);

        PresentacionesModel::create([
            'NOMBRE_PRESENTACION' => $request->NOMBRE_PRESENTACION,
        ]);

        return redirect()->route('presentaciones.index')
                         ->with('success', 'Presentación creada correctamente');
    }

    /**
     * Formulario para editar presentación
     */
    public function edit($id)
    {
        $presentacion = PresentacionesModel::findOrFail($id);
        return view('presentaciones.edit', compact('presentacion'));
    }

    /**
     * Actualizar presentación
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'NOMBRE_PRESENTACION' => 'required|string|max:100',
        ]);

        $presentacion = PresentacionesModel::findOrFail($id);
        $presentacion->update([
            'NOMBRE_PRESENTACION' => $request->NOMBRE_PRESENTACION,
        ]);

        return redirect()->route('presentaciones.index')
                         ->with('success', 'Presentación actualizada correctamente');
    }

    /**
     * Eliminar presentación
     */
    public function destroy($id)
    {
        $presentacion = PresentacionesModel::findOrFail($id);
        $presentacion->delete();

        return redirect()->route('presentaciones.index')
                         ->with('success', 'Presentación eliminada correctamente');
    }
}
