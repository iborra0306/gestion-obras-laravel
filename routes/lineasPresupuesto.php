<?php

use App\Http\Controllers\LineasPresupuestoController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->controller(LineasPresupuestoController::class)->group(function () {
    Route::post('/presupuestos/{presupuesto}/lineas', 'store')->name('presupuestos.lineas.store');
    // con scopeBindings() devuelve 404 si es de otro presupuesto
    Route::delete('/presupuestos/{presupuesto}/lineas/{linea}', 'destroy')->name('presupuestos.lineas.destroy')->scopeBindings();
});
