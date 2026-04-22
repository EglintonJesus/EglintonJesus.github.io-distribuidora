<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoriasController;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\MarcasController;
use App\Http\Controllers\MetodospagoController;
use App\Http\Controllers\PresentacionesController;
use App\Http\Controllers\ProductosController;
use App\Http\Controllers\ProveedoresController;
use App\Http\Controllers\TipodocumentoController;
use App\Http\Controllers\TipoventaController;
use App\Http\Controllers\VentasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StockController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/* ---------------------- AUTENTICACIÓN ---------------------- */
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* ---------------------- RUTA PRINCIPAL ---------------------- */
Route::get('/', function () {

    if (!session('admin_logged_in')) {
        return redirect()->route('login');
    }

    if (session('admin_rol') === 'admin') {
        return redirect()->route('dashboard');
    }

    if (session('admin_rol') === 'cajero') {
        return redirect()->route('dashboard.limited');
    }

    return redirect()->route('login');

});

/* ---------------------- DASHBOARDS ---------------------- */
Route::get('/dashboard', function () {
    if (!session('admin_logged_in') || session('admin_rol') !== 'admin') {
        return redirect()->route('login');
    }
    return view('dashboard');
})->name('dashboard');

Route::get('/dashboard_limited', function () {
    if (!session('admin_logged_in') || session('admin_rol') !== 'cajero') {
        return redirect()->route('login');
    }
    return view('dashboard_limited');
})->name('dashboard.limited');

/* ---------------------- ADMINISTRADOR ---------------------- */
Route::get('admin', [AdminController::class, 'show'])->name('admin.show');
Route::get('admin/edit', [AdminController::class, 'edit'])->name('admin.edit');
Route::put('admin', [AdminController::class, 'update'])->name('admin.update');
Route::delete('admin', [AdminController::class, 'destroy'])->name('admin.destroy');

/* ---------------------- RECURSOS ---------------------- */
Route::resource('categorias', CategoriasController::class);
Route::resource('clientes', ClientesController::class);
Route::resource('marcas', MarcasController::class);
Route::resource('metodospago', MetodospagoController::class);
Route::resource('presentaciones', PresentacionesController::class);
Route::resource('productos', ProductosController::class);
Route::resource('proveedores', ProveedoresController::class);
Route::resource('tipodocumento', TipodocumentoController::class);
Route::resource('tipoventa', TipoventaController::class);
Route::resource('ventas', VentasController::class);
Route::resource('stock', StockController::class);

/* ---------------------- RUTAS ESPECIALES VENTAS ---------------------- */

# 📌 Ruta AJAX para obtener datos del producto (precios automáticos)
Route::get('/ventas/obtener-datos-producto/{id}', 
    [VentasController::class, 'obtenerDatosProducto'])
    ->name('ventas.obtenerDatosProducto');

Route::get('/ventas/buscar-producto', [VentasController::class, 'buscarProducto'])
->name('ventas.buscarProducto');
