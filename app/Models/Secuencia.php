<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Secuencia extends Model
{
    protected $table = 'secuencias';

    protected $fillable = ['prefijo', 'siguiente'];

    public static function siguiente(string $prefijo): string
    {
        return DB::transaction(function () use ($prefijo) {
            $fila = static::where('prefijo', $prefijo)->lockForUpdate()->first()
                ?? static::create(['prefijo' => $prefijo, 'siguiente' => 1]);

            $numero = $fila->siguiente;
            $fila->increment('siguiente');

            return $prefijo . str_pad((string) $numero, 4, '0', STR_PAD_LEFT);
        });
    }
}
