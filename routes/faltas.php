<?php

use App\Http\Controllers\FaltasController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->controller(FaltasController::class)->group(function () {
    Route::get('/trabajadores/{trabajador}/faltas/create', 'create')->name('trabajadores.faltas.create');
    Route::post('/trabajadores/{trabajador}/faltas', 'store')->name('trabajadores.faltas.store');
    Route::delete('/trabajadores/{trabajador}/faltas/{falta}', 'destroy')->name('trabajadores.faltas.destroy');
    Route::get('/faltas', 'index')->name('faltas.index');
});

