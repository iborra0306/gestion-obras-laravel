<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LineaPresupuesto extends Model
{
    use HasFactory;

    protected $table = 'lineas_presupuesto';
    
    protected $fillable = ['presupuesto_id', 'descripcion', 'uds', 'precio'];

    protected function casts(): array
    {
        return [
            'uds' => 'integer',
        ];
    }

    protected function totalLinea(): Attribute
    {
        return Attribute::get(fn () => round($this->uds * $this->precio, 2));
    }

    public function presupuesto(): BelongsTo
    {
        return $this->belongsTo(Presupuesto::class, 'presupuesto_id');
    }
}
