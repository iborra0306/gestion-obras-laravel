<?php

namespace App\Models;

use App\Concerns\TieneBitacoras;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\TieneCodigo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gasto extends Model
{
    use TieneCodigo, TieneBitacoras;

    public const PREFIJO = 'GAS';

    protected $table = 'gastos';

    protected $fillable = ['obra_id', 'presupuesto_id', 'direccion_obra', 'inicio_obra', 'fin_obra', 'solicitud_obra', 'mandante', 'gestion_licencia', 'pago_icio'];

    protected function casts(): array
    {
        return [
            'inicio_obra'      => 'date:Y-m-d',
            'fin_obra'         => 'date:Y-m-d',
            'solicitud_obra'   => 'date:Y-m-d',
            'mandante'         => 'boolean',
            'gestion_licencia' => 'boolean',
            'pago_icio'        => 'boolean',
        ];
    }

    public function obra(): BelongsTo
    {
        return $this->belongsTo(Obra::class, 'obra_id');
    }

    public function presupuesto(): BelongsTo
    {
        return $this->belongsTo(Presupuesto::class, 'presupuesto_id');
    }
}
