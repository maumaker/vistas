<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; // Importamos el controlador

// Redirección inicial
Route::redirect('/', '/login');

// 1. Ruta GET: Muestra el formulario HTML (La que hicimos antes)
Route::get('/login', function () {
    return view('login');
})->name('login');

// 2. Ruta POST: Recibe los datos del formulario y los manda al controlador
Route::post('/login', [AuthController::class, 'login']);

// 3. Ruta GET Protegida: El Panel al que entran DESPUÉS del login
// El middleware('auth') es un guardia de seguridad: si no hay sesión, los patea al login.
Route::get('/panelbienvenida/panel', function () {
    return view('panelbienvenida.panel'); // <--- ¡Cambiamos el texto por la función view()!
})->middleware('auth')->name('panel');

// Ruta POST: Procesa el cierre de sesión
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas para el Registro
Route::get('/usuarios/registro', [AuthController::class, 'showRegister'])->name('registro');
Route::post('/usuarios/registro', [AuthController::class, 'register']);