<?php

namespace App\Http\Controllers;

use App\Models\TipodocumentoModel;
use Illuminate\Http\Request;

class TipodocumentoController extends Controller
{
    // ✅ Mostrar listado de tipos de documento con búsqueda
    public function index(Request $request)
    {
        $search = $request->input('search');

        $tipodocumentos = TipodocumentoModel::when($search, function ($query, $search) {
            return $query->where('ID_DOCUMENTO', 'like', "%{$search}%")
                         ->orWhere('TIPO', 'like', "%{$search}%");
        })->get();

        return view('tipodocumento.index', compact('tipodocumentos'));
    }

    // Mostrar formulario para crear tipo de documento
    public function create()
    {
        return view('tipodocumento.create');
    }

    // Guardar nuevo tipo de documento en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'TIPO' => 'required|string|max:50',
        ]);

        TipodocumentoModel::create($request->all());

        return redirect()->route('tipodocumento.index')
                         ->with('success', 'Tipo de documento creado correctamente');
    }

    // Mostrar un tipo de documento específico
    public function show($id)
    {
        $tipodocumento = TipodocumentoModel::findOrFail($id);
        return view('tipodocumento.show', compact('tipodocumento'));
    }

    // Mostrar formulario para editar tipo de documento
    public function edit($id)
    {
        $tipodocumento = TipodocumentoModel::findOrFail($id);
        return view('tipodocumento.edit', compact('tipodocumento'));
    }

    // Actualizar tipo de documento en la base de datos
    public function update(Request $request, $id)
    {
        $request->validate([
            'TIPO' => 'required|string|max:50',
        ]);

        $tipodocumento = TipodocumentoModel::findOrFail($id);
        $tipodocumento->update($request->all());

        return redirect()->route('tipodocumento.index')
                         ->with('success', 'Tipo de documento actualizado correctamente');
    }

    // Eliminar un tipo de documento
    public function destroy($id)
    {
        $tipodocumento = TipodocumentoModel::findOrFail($id);
        $tipodocumento->delete();

        return redirect()->route('tipodocumento.index')
                         ->with('success', 'Tipo de documento eliminado correctamente');
    }
}
