<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TorneoController;

// --- RUTAS PÚBLICAS ---
Route::get('/', function () { 
    return Auth::check() ? redirect()->route('torneos') : view('welcome'); 
})->name('login');

Route::post('/login-check', [UserController::class, 'login'])->name('login.post');


// --- RUTAS PROTEGIDAS ) ---
Route::middleware(['auth', 'no-back'])->group(function () {
    
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    
    // Pestañas generales
    Route::get('/torneos', [TorneoController::class, 'index'])->name('torneos');
    Route::get('/resultados', [TorneoController::class, 'resultados'])->name('resultados');
    Route::get('/conocenos', function () { return view('conocenos'); })->name('conocenos');
    
    // Perfil
    Route::get('/perfil', [UserController::class, 'showProfile'])->name('perfil');
    Route::put('/perfil/update', [UserController::class, 'updateProfile'])->name('perfil.update');

    // --- BLOQUEO DE ADMINISTRADOR (Solo para Kiriko / Admins) ---
    Route::middleware(['can:admin-only'])->group(function () {
        
        // Acciones de Torneos
        Route::post('/torneos/guardar', [TorneoController::class, 'store'])->name('torneos.store');
        Route::patch('/torneos/{id}/finalizar', [TorneoController::class, 'finalizar'])->name('torneos.finalizar');
        Route::delete('/torneos/{id}', [TorneoController::class, 'destroy'])->name('torneos.destroy');

        // Acciones de Resultados
        Route::post('/resultados/guardar', [TorneoController::class, 'storeResultado'])->name('resultados.store');

        // Panel de Administración de Usuarios (CRUD)
        Route::get('/admin-panel', [UserController::class, 'index'])->name('admin');
        Route::get('/admin/crear', function () { return view('create'); })->name('create');
        Route::post('/admin/registrar', [UserController::class, 'store'])->name('store');
        Route::get('/admin/{id}/editar', [UserController::class, 'edit'])->name('edit');
        Route::put('/admin/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/admin/{id}', [UserController::class, 'destroy'])->name('destroy');
    }); 

}); 