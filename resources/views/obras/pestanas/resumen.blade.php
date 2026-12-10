@use('App\Support\Formato')
@use('App\Services\ResumenFinanciero', 'R')

{{-- Indicadores --}}
<div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
    <x-kpi etiqueta="Total presupuesto">{{ Formato::n($r['total']) }} €</x-kpi>
    <x-kpi etiqueta="Gastos">{{ Formato::n($r['gastos']) }} €</x-kpi>
    <x-kpi etiqueta="Beneficio de caja" :tono="$r['beneficio'] < 0 ? 'negativo' : 'neutro'">{{ Formato::n($r['beneficio']) }} €</x-kpi>
    <x-kpi etiqueta="Pendiente de cobro">{{ Formato::n($r['debe']) }} €</x-kpi>
    <x-kpi etiqueta="Margen proyectado">{{ Formato::n($r['margen_proyectado']) }} €</x-kpi>
</div>

<div class="grid items-start gap-6 lg:grid-cols-2">
{{-- Cobro y estado --}}
<x-tarjeta titulo="Cobro">
    <x-progreso :porcentaje="$r['porcentaje_cobrado']" />
    <p class="mt-2 text-sm text-slate-600">{{ Formato::n($r['porcentaje_cobrado'], 1) }} % cobrado</p>

    <div class="mt-3 flex gap-2">
        <x-insignia :color="R::COLOR_PAGO[$r['estado_pago']]">{{ R::TEXTO_PAGO[$r['estado_pago']] }}</x-insignia>
        <x-insignia :color="$r['salud']">{{ R::TEXTO_SALUD[$r['salud']] }}</x-insignia>
    </div>
</x-tarjeta>

{{-- Datos de la obra --}}
<x-tarjeta titulo="Datos de la obra">
    <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
        <x-dato etiqueta="Código">{{ $obra->codigo }}</x-dato>
        <x-dato etiqueta="Descripción">{{ $obra->descripcion }}</x-dato>
        <x-dato etiqueta="Cliente">{{ $obra->cliente?->nombre_completo }}</x-dato>
    </dl>
</x-tarjeta>
</div>

{{-- Presupuestos vinculados --}}
<x-tarjeta titulo="Presupuestos" :contador="$obra->presupuestos->count()" :relleno="false">
    <x-tabla :columnas="['Código', 'Estado', 'Total']" :derecha="['Total']" vacio="No hay presupuestos vinculados." plano>
        @foreach ($obra->presupuestos as $presupuesto)
            <tr>
                <td><a href="{{ route('presupuestos.show', $presupuesto->id) }}">{{ $presupuesto->codigo }}</a></td>
                <td><x-insignia :color="$presupuesto->estado === 'aprobado' ? 'verde' : 'gris'">{{ $presupuesto->estado === 'aprobado' ? 'Aprobado' : 'No aprobado' }}</x-insignia></td>
                <td class="text-right tabular-nums">{{ Formato::n($presupuesto->total) }} €</td>
            </tr>
        @endforeach
    </x-tabla>

    <div class="border-t border-slate-200 bg-slate-50/60 p-5">
        <x-formulario :action="route('obras.vincular-presupuesto', $obra->id)" boton="Vincular" compacto>
            <x-selector name="presupuesto_id" etiqueta="Presupuesto libre del cliente" :opciones="$libres->pluck('codigo', 'id')" vacio="Elige uno" />
        </x-formulario>
    </div>
</x-tarjeta>

