<?php

namespace App\Services;

use App\Models\Obra;

class ResumenFinanciero
{
    public const TEXTO_PAGO = ['pendiente' => 'Pendiente', 'parcial' => 'Parcial', 'pagado' => 'Pagado'];
    public const TEXTO_SALUD = ['verde' => 'Verde', 'ambar' => 'Ámbar', 'rojo' => 'Rojo'];
    public const TEXTO_ESTADO = ['proceso' => 'En proceso', 'finalizado' => 'Finalizada'];

    public const COLOR_PAGO = ['pendiente' => 'rojo', 'parcial' => 'ambar', 'pagado' => 'verde'];

    public function obra(Obra $obra): array
    {
        // ingresos y gastos
        $total = round($obra->presupuestos()->where('estado', 'aprobado')->with('lineas')->get()->sum('total'), 2);

        $lineas = $obra->lineasTrabajo()->get();
        $horas = round($lineas->sum('horas'), 2);
        $moo = round($lineas->sum(fn ($l) => $l->horas * $l->coste_hora), 2);

        $proveedores = round($obra->partesProveedor()->sum('importe'), 2);
        $especialistas = round($obra->partesEspecialista()->sum('importe'), 2);
        $gastos = round($moo + $proveedores + $especialistas, 2);

        $ingresos = round($obra->ingresos()->sum('importe'), 2);

        // Indicadores
        $beneficio = round($ingresos - $gastos, 2);
        $debe = round($total - $ingresos, 2);
        $margen = round($total - $gastos, 2);

        $porcentaje = $total > 0
            ? round(min(100, max(0, ($total - $debe) * 100 / $total)), 1)
            : 0;
        
        $estadoPago = match (true) {
            $ingresos <= 0 => 'pendiente',
            $ingresos < $total => 'parcial',
            default => 'pagado',
        };

        $salud = match (true) {
            $beneficio < 0 => 'rojo',
            $estadoPago === 'pagado' => 'verde',
            default => 'ambar',
        };

        return [
            'total' => $total,
            'horas_totales' => $horas,
            'coste_moo' => $moo,
            'coste_proveedores' => $proveedores,
            'coste_especialistas' => $especialistas,
            'gastos' => $gastos,
            'ingresos' => $ingresos,
            'beneficio' => $beneficio,
            'debe' => $debe,
            'margen_proyectado' => $margen,
            'porcentaje_cobrado' => $porcentaje,
            'estado_pago' => $estadoPago,
            'salud' => $salud,
            'coste_hora' => $horas > 0 ? round($moo / $horas, 2) : 0,
            'estado' => ($debe <= 0 && $ingresos < 0) ? 'finalizado' : 'proceso',
        ];
    }
}
