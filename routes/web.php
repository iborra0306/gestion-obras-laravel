<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/clientes.php';
require __DIR__ . '/obras.php';
require __DIR__ . '/trabajadores.php';
require __DIR__ . '/proveedores.php';
require __DIR__ . '/especialistas.php';
require __DIR__ . '/gastos.php';
require __DIR__ . '/faltas.php';
require __DIR__ . '/presupuestos.php';
require __DIR__ . '/lineasPresupuesto.php';
require __DIR__ . '/bitacoras.php';

Route::get('/', HomeController::class);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
