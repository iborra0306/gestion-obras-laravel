<?php

namespace App\Services;

use App\Exceptions\ReglaNegocioException;
use App\Models\Obra;
use Illuminate\Support\Facades\DB;

class ObraService
{
    public function crear(array $datos): Obra
    {
        return DB::transaction(function () use ($datos) {
            $obra = Obra::create($datos);
            $obra->gasto()->create();

            return $obra;
        });
    }

    public function borrar(Obra $obra): void
    {
        if($obra->ingresos()->exists()) {
            throw new ReglaNegocioException(("No se puede borrar la obra {$obra->codigo}: tiene ingresos."));
        }

        DB::transaction(function () use ($obra) {
            $obra->partesTrabajo()->get()->each->delete(); // uno a uno asi salta el evento de Eloquent
            $obra->presupuestos()->update(['obra_id' => null]);
            $obra->gasto?->delete();
            $obra->delete();
        });
    }
}
