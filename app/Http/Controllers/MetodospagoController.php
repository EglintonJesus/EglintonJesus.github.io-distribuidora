<?php

namespace App\Http\Controllers;

use App\Models\MetodospagoModel;
use Illuminate\Http\Request;

class MetodospagoController extends Controller
{
    // Mostrar listado de métodos de pago
   public function index(Request $request)
{
    $search = $request->input('search');

    $metodospagos = \App\Models\MetodospagoModel::when($search, function ($query, $search) {
        $query->where('ID_PAGO', 'like', "%{$search}%")
              ->orWhere('TIPO_PAGO', 'like', "%{$search}%");
    })->get();

    return view('metodospago.index', compact('metodospagos'));
}
    

    // Mostrar formulario para crear un método de pago
    public function create()
    {
        return view('metodospago.create');
    }

    // Guardar nuevo método de pago en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'TIPO_PAGO' => 'required|string|max:50',
        ]);

        MetodospagoModel::create($request->all());

        return redirect()->route('metodospago.index')
                         ->with('success', 'Método de pago creado correctamente');
    }

    // Mostrar un método de pago específico
    public function show($id)
    {
        $metodospago = MetodospagoModel::findOrFail($id);
        return view('metodospago.show', compact('metodospago'));
    }

    // Mostrar formulario para editar método de pago
    public function edit($id)
    {
        $metodospago = MetodospagoModel::findOrFail($id);
        return view('metodospago.edit', compact('metodospago'));
    }

    // Actualizar el método de pago en la base de datos
    public function update(Request $request, $id)
    {
        $request->validate([
            'TIPO_PAGO' => 'required|string|max:50',
        ]);

        $metodospago = MetodospagoModel::findOrFail($id);
        $metodospago->update($request->all());

        return redirect()->route('metodospago.index')
                         ->with('success', 'Método de pago actualizado correctamente');
    }

    // Eliminar un método de pago
    public function destroy($id)
    {
        $metodospago = MetodospagoModel::findOrFail($id);
        $metodospago->delete();

        return redirect()->route('metodospago.index')
                         ->with('success', 'Método de pago eliminado correctamente');
    }
}
