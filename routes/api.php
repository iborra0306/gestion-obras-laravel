<?php

use App\Http\Controllers\API\ClienteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Psr\Http\Message\ServerRequestInterface;
use Tqdev\PhpCrudApi\Api as CrudApi;
use Tqdev\PhpCrudApi\Config\Config;

Route::prefix('v1')->name('api.')->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('user', fn (Request $request) => $request->user());
        Route::apiResource('clientes', ClienteController::class)->parameters(['clientes' => 'cliente']);
    });
});

Route::any('records/{any}', function (ServerRequestInterface $request) {
    $conexion = config('database.connections.' . config('database.default'));
    $sqlite = $conexion['driver'] === 'sqlite';

    $config = new Config(array_filter([
        'driver' => $sqlite ? 'sqlite' : 'mysql',
        'address' => $sqlite ? $conexion['database'] : $conexion['host'],
        'port' => $sqlite ? null : $conexion['port'],
        'database' => $conexion['database'],
        'username' => $conexion['username'] ?? null,
        'password' => $conexion['password'] ?? null,
        'basePath' => '/api',
        'tables' => implode(',', config('gestionobras.tablas_crud_api')),
    ], fn ($valor) => $valor !== null));

    $response = (new CrudApi($config))->handle($request);

    // Un listado llega como { "records": [...] }: se devuelve el array, con el total en una cabecera.
    $cuerpo = (string) $response->getBody();
    $json = json_decode($cuerpo, true);
    if (isset($json['records'])) {
        return response()->json($json['records'], 200, ['X-Total-Count' => count($json['records'])]);
    }

    return response($cuerpo, $response->getStatusCode(), ['Content-Type' => 'application/json']);
})->where('any', '.*');
