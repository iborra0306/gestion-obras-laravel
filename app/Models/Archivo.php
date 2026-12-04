<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class Archivo extends Model
{
    protected $table = 'archivos';

    protected $fillable = ['nombre_archivo', 'ruta', 'tipo'];

    public function archivable(): MorphTo
    {
        return $this->morphTo();
    }

    protected static function booted(): void
    {
        static::deleting(function ($archivo) {
            Storage::delete($archivo->ruta);
        });
    }
}
