@use('App\Support\Formato')
@use('App\Services\ResumenFinanciero', 'R')

<x-layout titulo="Gasto">
    <x-cabecera :titulo="$gasto->codigo" subtitulo="Ficha de gasto" :migas="['Seguimiento de gastos' => route('gastos.index')]">
        <x-boton :href="route('gastos.edit', $gasto->id)">Editar</x-boton>
    </x-cabecera>

    <div class="grid items-start gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-tarjeta titulo="Datos">
                <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-3">
                    <x-dato etiqueta="Codigo">{{ $gasto->codigo }}</x-dato>
                    <x-dato etiqueta="Direccion Obra">{{ $gasto->direccion_obra ?? 'Sin direccion'}}</x-dato>
                    <x-dato etiqueta="Inicio obra">{{ $gasto->inicio_obra ?? '-'}}</x-dato>
                    <x-dato etiqueta="Fin obra">{{ $gasto->fin_obra ?? ''}}</x-dato>
                    <x-dato etiqueta="Solicitud obra">{{ $gasto->solicitud_obra}}</x-dato>
                    <x-dato etiqueta="Mandante">{{ $gasto->mandante  ? 'Si' : 'No'}}</x-dato>
                    <x-dato etiqueta="Gestion licencia">{{ $gasto->gestion_licencia ? 'Si' : 'No'}}</x-dato>
                    <x-dato etiqueta="Pago ICIO">{{ $gasto->pago_icio ? 'Si' : 'No'}}</x-dato>
                    <x-dato etiqueta="Obra">{{ $gasto->obra->codigo }}</x-dato>
                    <x-dato etiqueta="Presupuesto">{{ $gasto->presupuesto?->codigo ?? 'Sin presupuesto'}}</x-dato>
                    <x-dato etiqueta="Obra"><a href="{{ route('obras.show', $gasto->obra) }}">{{ $gasto->obra->codigo }}</a></x-dato>
                    <x-dato etiqueta="Gastos">{{ Formato::n($r['gastos']) }} €</x-dato>
                    <x-dato etiqueta="Ingresos">{{ Formato::n($r['ingresos']) }} €</x-dato>
                    <x-dato etiqueta="Beneficio real">{{ Formato::n($r['beneficio']) }} €</x-dato>
                    <x-dato etiqueta="Pendiente">{{ Formato::n($r['debe']) }} €</x-dato>
                    <x-dato etiqueta="Estado">{{ R::TEXTO_ESTADO[$r['estado']] }}</x-dato>
                </dl>
            </x-tarjeta>
        </div>

        <aside class="space-y-6">
            @include('bitacoras.observaciones', ['modelo' => $gasto, 'tipo' => 'gastos'])
        </aside>
    </div>
</x-layout>