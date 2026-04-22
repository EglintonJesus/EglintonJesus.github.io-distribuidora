<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    // Solo el usuario puede acceder a este dashboard
    public function __construct()
    {
        $this->middleware('role:user'); // Asegurando que solo los usuarios tengan acceso
    }

    public function dashboard()
    {
        // Vista más limitada, solo con acceso a lo permitido
        return view('user.dashboard');
    }
}
