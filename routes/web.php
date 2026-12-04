<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ArbolController;

// Página principal
Route::get('/', [ArbolController::class, 'index'])->name('inicio');

// Inicio de sesión
Route::get('/login', function () {
    return view('login');
})->name('login');

// Procesar inicio de sesión
Route::post('/login', function (Request $request) {

    $datos = $request->validate([
        'nombre' => 'required|string|max:100',
        'rol' => 'required|in:administrador,estudiante,visitante'
    ]);

    session([
        'nombre' => $datos['nombre'],
        'rol' => $datos['rol']
    ]);

    return redirect('/' . $datos['rol']);

})->name('login.entrar');

// Página del administrador
Route::get('/administrador', function () {
    if (session('rol') !== 'administrador') {
        return redirect('/login');
    }

    return view('panel', ['tipo' => 'Administrador']);
});

// Página del estudiante
Route::get('/estudiante', function () {
    if (session('rol') !== 'estudiante') {
        return redirect('/login');
    }

    return view('panel', ['tipo' => 'Estudiante']);
});

// Página del visitante
Route::get('/visitante', function () {
    if (session('rol') !== 'visitante') {
        return redirect('/login');
    }

    return view('panel', ['tipo' => 'Visitante']);
});

// Cerrar sesión
Route::post('/logout', function () {
    session()->flush();

    return redirect('/login');
})->name('logout');

// Registrar árboles
Route::post('/registrar-arbol', [ArbolController::class, 'store'])
    ->name('arboles.store');

// Páginas informativas
Route::get('/importancia', fn() => view('importancia'))->name('importancia');
Route::get('/beneficios', fn() => view('beneficios'))->name('beneficios');
Route::get('/equipo', fn() => view('equipo'))->name('equipo');
Route::get('/plantas', fn() => view('plantas'))->name('plantas');
