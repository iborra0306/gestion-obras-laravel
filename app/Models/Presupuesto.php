<?php

namespace App\Models;

use App\Concerns\TieneBitacoras;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\TieneCodigo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\LineaPresupuesto;

class Presupuesto extends Model
{
    use TieneCodigo, HasFactory, TieneBitacoras;

    public const PREFIJO = 'PREP';

    protected $table = 'presupuestos';

    protected $fillable = ['fecha', 'cliente_id', 'obra_id', 'nombre_cliente', 'nif', 'direccion', 'telefono', 'iva', 'estado'];

    protected function casts(): array
    {
        return [
            'fecha' => 'date:Y-m-d',
            'iva'   => 'float',
        ];
    }

    protected $attributes = [
        'iva'    => 21,
        'estado' => 'no_aprobado',
    ];

    protected static function booted(): void
    {
        static::creating(function (Presupuesto $p) {

            $p->fecha ??= now()->toDateString();

            $cliente = Cliente::find($p->cliente_id);
            if ($cliente) {
                $p->nombre_cliente ??= $cliente->nombre . ' ' . $cliente->apellidos;
                $p->nif ??= $cliente->nif;
                $p->direccion ??= $cliente->direccion;
                $p->telefono ??= $cliente->telefono;
            }

        });
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function obra(): BelongsTo
    {
        return $this->belongsTo(Obra::class, 'obra_id');
    }

    public function lineas(): HasMany
    {
        return $this->hasMany(LineaPresupuesto::class);
    }

    public function gasto(): HasOne
    {
        return $this->hasOne(Gasto::class);
    }

    public function proveedores(): BelongsToMany
    {
        return $this->belongsToMany(Proveedor::class, 'presupuesto_proveedor', 'presupuesto_id', 'proveedor_id');
    }

    public function especialistas(): BelongsToMany
    {
        return $this->belongsToMany(Especialista::class, 'especialista_presupuesto', 'presupuesto_id', 'especialista_id');
    }

    protected function baseImponible(): Attribute
    {
        return Attribute::get(fn () => round($this->lineas->sum('total_linea'), 2));
    }

    protected function cuotaIva(): Attribute
    {
        return Attribute::get(fn () => round($this->base_imponible * ($this->iva ?? 21) / 100, 2));
    }

    protected function total(): Attribute
    {
        return Attribute::get(fn () => round($this->base_imponible + $this->cuota_iva, 2));
    }
}
