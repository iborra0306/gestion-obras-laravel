<?php

use App\Http\Controllers\ObrasController;
use Illuminate\Support\Facades\Route;

Route::controller(ObrasController::class)->prefix('obras')->name('obras.')->group(function () {
    Route::middleware('auth')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('show/{id}', 'show')->whereNumber('id')->name('show');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('edit/{id}', 'edit')->whereNumber('id')->name('edit');
        Route::put('update/{id}', 'update')->name('update')->whereNumber('id');
        Route::delete('destroy/{id}', 'destroy')->name('destroy')->whereNumber('id');
        // vincular obra-presupuesto
        Route::post('/{obra}/vincular-presupuesto', 'vincularPresupuesto')->name('vincular-presupuesto');
        // Rutas para partes-trabajo
        Route::get('/{obra}/partes-trabajo/create', 'create')->name('partes-trabajo.create');
        Route::post('/{obra}/partes-trabajo', 'store')->name('partes-trabajo.store');
        Route::delete('/{obra}/partes-trabajo/{parte}', 'destroy')->name('partes-trabajo.destroy');
    });
});
