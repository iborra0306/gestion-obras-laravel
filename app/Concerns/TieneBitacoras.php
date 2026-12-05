<?php

namespace App\Concerns;

use App\Models\Archivo;
use App\Models\Incidencia;
use App\Models\Observacion;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait TieneBitacoras
{
    public static function bootTieneBitacoras(): void
    {
        static::deleting(function ($modelo) {
            $modelo->observaciones()->delete();
            $modelo->incidencias()->delete();
            $modelo->archivos()->get()->each->delete();
        });
    }

    public function observaciones(): MorphMany
    {
        return $this->morphMany(Observacion::class, 'observable')->latest()->latest('id');
    }

    public function incidencias(): MorphMany
    {
        return $this->morphMany(Incidencia::class, 'incidentable')->latest()->latest('id');
    }

    public function archivos(): MorphMany
    {
        return $this->morphMany(Archivo::class, 'archivable');
    }
}
