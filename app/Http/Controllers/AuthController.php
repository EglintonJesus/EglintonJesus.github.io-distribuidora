<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminModel;

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Procesar login
    public function login(Request $request)
    {
        $request->validate([
            'USUARIO' => 'required',
            'CONTRASENA' => 'required',
        ]);

        // Buscar usuario en la base de datos
        $admin = AdminModel::where('USUARIO', $request->USUARIO)
            ->where('CONTRASENA', $request->CONTRASENA) // 🔴 sin hash (debería usarse hash en prod)
            ->first();

        if ($admin) {
            // Guardar datos en sesión
            session([
                'admin_logged_in' => true,
                'admin_usuario'   => $admin->USUARIO,
                'admin_rol'       => $admin->ROL, // Guardamos el rol
            ]);

            // Redirigir según el rol
            if ($admin->ROL === 'admin') {
                return redirect('/dashboard');
            } elseif ($admin->ROL === 'cajero') {
                return redirect('/dashboard_limited');
            }
        }

        // Si las credenciales no coinciden
        return back()->withErrors(['USUARIO' => 'Credenciales inválidas'])->withInput();
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/login');
    }
}
