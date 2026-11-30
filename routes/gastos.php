<?php

use App\Http\Controllers\GastosController;
use Illuminate\Support\Facades\Route;

Route::controller(GastosController::class)->prefix('gastos')->name('gastos.')->group(function () {
    Route::middleware('auth')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('show/{id}', 'show')->name('show')->whereNumber('id');
        Route::get('edit/{id}', 'edit')->name('edit')->whereNumber('id');
        Route::put('update/{id}', 'update')->name('update')->whereNumber('id');
    });
});
