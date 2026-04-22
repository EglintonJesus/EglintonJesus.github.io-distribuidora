<?php

namespace App\Http\Controllers;

use App\Models\ClientesModel;
use Illuminate\Http\Request;

class ClientesController extends Controller
{
    // Mostrar listado de clientes
    public function index(Request $request)
    {
        $search = $request->input('search');

        $clientes = ClientesModel::when($search, function ($query, $search) {
            return $query->where('NOMBRES', 'like', "%{$search}%")
                         ->orWhere('APELLIDOS', 'like', "%{$search}%")
                         ->orWhere('DNI', 'like', "%{$search}%")
                         ->orWhere('TELEFONO', 'like', "%{$search}%")
                         ->orWhere('DIRECCION', 'like', "%{$search}%");
        })->get();

        return view('clientes.index', compact('clientes'));
    }

    // Mostrar formulario para crear un cliente
    public function create()
    {
        return view('clientes.create');
    }

    // Guardar nuevo cliente en la base de datos
    public function store(Request $request)
    {
        // ✅ Validaciones (ajustadas a tu estructura real)
        $request->validate([
            'TIPO_DOCUMENTO' => 'required|string|max:30',
            'DNI' => 'required|digits:8|unique:CLIENTES,DNI',
            'NOMBRES' => 'required|string|max:100',
            'APELLIDOS' => 'required|string|max:100',
            'TELEFONO' => 'nullable|string|max:20|unique:CLIENTES,TELEFONO',
            'DIRECCION' => 'nullable|string|max:150',
            'CORREO' => 'nullable|email|max:100|unique:CLIENTES,CORREO',
        ], [
            'DNI.unique' => 'Ya existe un cliente con este DNI.',
            'TELEFONO.unique' => 'Este número de teléfono ya está registrado.',
            'CORREO.unique' => 'Este correo electrónico ya está registrado.',
        ]);

        // Crear el cliente
        ClientesModel::create($request->all());

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente creado correctamente.');
    }

    // Mostrar un cliente específico
    public function show($id)
    {
        $cliente = ClientesModel::findOrFail($id);
        return view('clientes.show', compact('cliente'));
    }

    // Mostrar formulario para editar cliente
    public function edit($id)
    {
        $cliente = ClientesModel::findOrFail($id);
        return view('clientes.edit', compact('cliente'));
    }

    // Actualizar cliente en la base de datos
    public function update(Request $request, $id)
    {
        // ✅ Validaciones (evitando conflicto con el mismo registro al editar)
        $request->validate([
            'TIPO_DOCUMENTO' => 'required|string|max:30',
            'DNI' => 'required|digits:8|unique:CLIENTES,DNI,' . $id . ',ID_CLIENTE',
            'NOMBRES' => 'required|string|max:100',
            'APELLIDOS' => 'required|string|max:100',
            'TELEFONO' => 'nullable|string|max:20|unique:CLIENTES,TELEFONO,' . $id . ',ID_CLIENTE',
            'DIRECCION' => 'nullable|string|max:150',
            'CORREO' => 'nullable|email|max:100|unique:CLIENTES,CORREO,' . $id . ',ID_CLIENTE',
        ], [
            'DNI.unique' => 'Ya existe un cliente con este DNI.',
            'TELEFONO.unique' => 'Este número de teléfono ya está registrado.',
            'CORREO.unique' => 'Este correo electrónico ya está registrado.',
        ]);

        $cliente = ClientesModel::findOrFail($id);
        $cliente->update($request->all());

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente actualizado correctamente.');
    }

    // Eliminar un cliente
    public function destroy($id)
    {
        $cliente = ClientesModel::findOrFail($id);
        $cliente->delete();

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente eliminado correctamente.');
    }
}
