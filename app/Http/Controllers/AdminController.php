<?php

namespace App\Http\Controllers;

use App\Models\AdminModel;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Obtener el único administrador
    public function show()
    {
        return AdminModel::first(); // Obtener el primer y único administrador
    }

    // Actualizar el único administrador
    public function update(Request $request)
    {
        $admin = AdminModel::first(); // Obtener el primer y único administrador

        // Actualizar datos del administrador
        $admin->update([
            'USUARIO' => $request->USUARIO,
            'CONTRASENA' => bcrypt($request->CONTRASENA),
            'role' => $request->role,
        ]);

        return response()->json($admin);
    }

    // Eliminar el único administrador (en caso extremo)
    public function destroy()
    {
        $admin = AdminModel::first(); // Obtener el primer y único administrador
        $admin->delete();

        return response()->json(['message' => 'Administrador eliminado']);
    }
}
