<?php

namespace App\Providers;

use App\Models\Cliente;
use App\Models\Especialista;
use App\Models\Gasto;
use App\Models\Ingreso;
use App\Models\Obra;
use App\Models\ParteEspecialista;
use App\Models\ParteProveedor;
use App\Models\ParteTrabajo;
use App\Models\Presupuesto;
use App\Models\Proveedor;
use App\Models\Trabajador;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Relation::enforceMorphMap([
            'users' => User::class,
            'clientes' => Cliente::class,
            'trabajadores' => Trabajador::class,
            'proveedores' => Proveedor::class,
            'especialistas' => Especialista::class,
            'presupuestos' => Presupuesto::class,
            'obras' => Obra::class,
            'gastos' => Gasto::class,
            'ingresos' => Ingreso::class,
            'partes-trabajo' => ParteTrabajo::class,
            'partes-proveedor' => ParteProveedor::class,
            'partes-especialista' => ParteEspecialista::class,
        ]);
    }
}
