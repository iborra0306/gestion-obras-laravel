<?php

use App\Http\Controllers\IngresoController;
use App\Http\Controllers\ObrasController;
use App\Http\Controllers\PartesEspecialistaController;
use App\Http\Controllers\PartesProveedorController;
use App\Http\Controllers\PartesTrabajoController;
use App\Http\Controllers\IngresosController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // obra
    Route::controller(ObrasController::class)->prefix('obras')->name('obras.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('show/{id}', 'show')->whereNumber('id')->name('show');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('edit/{id}', 'edit')->whereNumber('id')->name('edit');
        Route::put('update/{id}', 'update')->whereNumber('id')->name('update');
        Route::delete('destroy/{id}', 'destroy')->whereNumber('id')->name('destroy');
        Route::post('{obra}/vincular-presupuesto', 'vincularPresupuesto')->name('vincular-presupuesto');
    });

    // partes-trabajo
    Route::controller(PartesTrabajoController::class)->prefix('obras/{obra}/partes-trabajo')->name('obras.partes-trabajo.')->group(function () {
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::delete('{parte}', 'destroy')->name('destroy');
    });

    // partes-proveedor
    Route::controller(PartesProveedorController::class)->prefix('obras/{obra}/partes-proveedor')->name('obras.partes-proveedor.')->group(function () {
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::delete('{parte}', 'destroy')->name('destroy');
    });

    // partes-especialista
    Route::controller(PartesEspecialistaController::class)->prefix('obras/{obra}/partes-especialista')->name('obras.partes-especialista.')->group(function () {
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::delete('{parte}', 'destroy')->name('destroy');
    });

    // ingresos
    Route::controller(IngresosController::class)->prefix('obras/{obra}/ingresos')->name('obras.ingresos.')->group(function () {
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::delete('{ingreso}', 'destroy')->name('destroy');
    });
});
