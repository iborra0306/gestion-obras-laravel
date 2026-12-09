<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Falta extends Model
{
    use HasFactory;

    protected $table = 'faltas';

    public const TIPOS = [
        'vacaciones'    => 'Vacaciones',
        'baja_medica'   => 'Baja médica',
        'personal'      => 'Personal',
        'injustificada' => 'Injustificada',
        'otro'          => 'Otro',
    ];

    // Color de la insignia de cada tipo (x-insignia)
    public const COLORES = [
        'vacaciones'    => 'azul',
        'baja_medica'   => 'ambar',
        'personal'      => 'gris',
        'injustificada' => 'rojo',
        'otro'          => 'gris',
    ];

    protected $fillable = ['trabajador_id', 'fecha_inicio', 'fecha_fin', 'tipo', 'motivo', 'user_id'];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date:Y-m-d',
            'fecha_fin'    => 'date:Y-m-d',
        ];
    }

    protected $attributes = [
        'tipo' => 'vacaciones',
    ];

    protected function dias(): Attribute
    {
        return Attribute::get(
            fn () => (int) $this->fecha_inicio->diffInDays($this->fecha_fin) + 1
        );
    }

    public function trabajador(): BelongsTo
    {
        return $this->belongsTo(Trabajador::class, 'trabajador_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Texto legible del tipo: $falta->tipo_texto
    public function getTipoTextoAttribute(): string
    {
        return self::TIPOS[$this->tipo] ?? '—';
    }

    // Días de la falta, contando el primero y el último: $falta->dias
    public function getDiasAttribute(): int
    {
        return $this->fecha_inicio->diffInDays($this->fecha_fin) + 1;
    }
}
