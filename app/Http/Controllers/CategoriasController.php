<?php

namespace App\Http\Controllers;

use App\Models\CategoriasModel;
use Illuminate\Http\Request;

class CategoriasController extends Controller
{
    // Mostrar listado de categorías con buscador
    public function index(Request $request)
    {
        $search = $request->input('search');

        $categorias = CategoriasModel::when($search, function ($query, $search) {
            return $query->where('NOMBRE_CATEGORIA', 'like', "%{$search}%");
        })
        ->orderBy('ID_CATEGORIA', 'DESC')
        ->get();

        return view('categorias.index', compact('categorias'));
    }

    // Mostrar formulario para crear una categoría con opciones fijas
    public function create()
    {
        $todasLasOpciones = ['CERVEZAS', 'GASEOSAS', 'CIGARROS', 'ENERGIZANTES', 'AGUA', 'HIELO'];

        $categoriasExistentes = CategoriasModel::pluck('NOMBRE_CATEGORIA')
            ->map(fn($c) => strtoupper($c))
            ->toArray();

        $opcionesDisponibles = array_diff($todasLasOpciones, $categoriasExistentes);

        return view('categorias.create', compact('opcionesDisponibles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NOMBRE_CATEGORIA' => 'nullable|string|max:100',
            'NOMBRE_CATEGORIA_MANUAL' => 'nullable|string|max:100',
        ]);

        $nombre = $request->input('NOMBRE_CATEGORIA_MANUAL')
            ? strtoupper($request->input('NOMBRE_CATEGORIA_MANUAL'))
            : strtoupper($request->input('NOMBRE_CATEGORIA'));

        if (!$nombre) {
            return back()->withErrors(['NOMBRE_CATEGORIA' => 'Debes seleccionar o escribir una categoría.'])
                         ->withInput();
        }

        if (CategoriasModel::whereRaw('UPPER(NOMBRE_CATEGORIA) = ?', [$nombre])->exists()) {
            return back()->withErrors(['NOMBRE_CATEGORIA' => 'La categoría ya existe.'])
                         ->withInput();
        }

        CategoriasModel::create([
            'NOMBRE_CATEGORIA' => $nombre,
        ]);

        return redirect()->route('categorias.index')
                         ->with('success', 'Categoría creada correctamente');
    }

    public function show($id)
    {
        $categoria = CategoriasModel::findOrFail($id);
        return view('categorias.show', compact('categoria'));
    }

    public function edit($id)
    {
        $categoria = CategoriasModel::findOrFail($id);

        $todasLasOpciones = ['CERVEZAS', 'GASEOSAS', 'CIGARROS', 'ENERGIZANTES', 'AGUA', 'HIELO'];

        // ❗ CORREGIDO: USAR ID_CATEGORIA, NO "id"
        $categoriasExistentes = CategoriasModel::where('ID_CATEGORIA', '!=', $id)
            ->pluck('NOMBRE_CATEGORIA')
            ->map(fn($c) => strtoupper($c))
            ->toArray();

        $opcionesDisponibles = array_merge(
            [strtoupper($categoria->NOMBRE_CATEGORIA)],
            array_diff($todasLasOpciones, $categoriasExistentes)
        );

        return view('categorias.edit', compact('categoria', 'opcionesDisponibles'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'NOMBRE_CATEGORIA' => 'nullable|string|max:100',
            'NOMBRE_CATEGORIA_MANUAL' => 'nullable|string|max:100',
        ]);

        $nombre = $request->input('NOMBRE_CATEGORIA_MANUAL')
            ? strtoupper($request->input('NOMBRE_CATEGORIA_MANUAL'))
            : strtoupper($request->input('NOMBRE_CATEGORIA'));

        if (!$nombre) {
            return back()->withErrors(['NOMBRE_CATEGORIA' => 'Debes seleccionar o escribir una categoría.'])
                         ->withInput();
        }

        // ❗ CORREGIDO: USAR ID_CATEGORIA
        if (CategoriasModel::whereRaw('UPPER(NOMBRE_CATEGORIA) = ?', [$nombre])
            ->where('ID_CATEGORIA', '!=', $id)
            ->exists()) {
            return back()->withErrors(['NOMBRE_CATEGORIA' => 'La categoría ya existe.'])
                         ->withInput();
        }

        $categoria = CategoriasModel::findOrFail($id);
        $categoria->update([
            'NOMBRE_CATEGORIA' => $nombre,
        ]);

        return redirect()->route('categorias.index')
                         ->with('success', 'Categoría actualizada correctamente');
    }

    public function destroy($id)
    {
        $categoria = CategoriasModel::findOrFail($id);
        $categoria->delete();

        return redirect()->route('categorias.index')
                         ->with('success', 'Categoría eliminada correctamente');
    }
}
