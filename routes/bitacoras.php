<?php

use App\Http\Controllers\BitacorasController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->controller(BitacorasController::class)->group(function () {
    Route::post('{tipo}/{id}/observaciones', 'observacion')->name('bitacoras.observaciones')
        ->whereIn('tipo', ['clientes', 'trabajadores', 'proveedores', 'especialistas', 'obras', 'presupuestos', 'gastos', 'ingresos']);

    Route::post('{tipo}/{id}/incidencias', 'incidencia')->name('bitacoras.incidencias')
        ->whereIn('tipo', ['obras', 'presupuestos', 'partes-trabajo', 'partes-proveedor', 'partes-especialista']);

    Route::post('{tipo}/{id}/archivos', 'archivo')
        ->name('bitacoras.archivos')
        ->whereIn('tipo', ['trabajadores', 'proveedores', 'especialistas', 'obras', 'presupuestos', 'gastos', 'ingresos', 'partes-proveedor', 'partes-especialista']);

    Route::get('archivos/{id}/descarga', 'descargar')->name('archivos.descarga');
    Route::delete('archivos/{id}', 'borrar')->name('archivos.destroy');
});