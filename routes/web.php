<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 🔐 RUTAS PROTEGIDAS
Route::middleware(['auth', 'rol:admin,administrativo'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('agremiados', \App\Http\Controllers\AgremiadoController::class);
    Route::resource('cuotas', \App\Http\Controllers\CuotaController::class);
    Route::resource('dependencias', \App\Http\Controllers\DependenciaController::class);

});

// PERFIL (LO DEJA BREEZE)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';