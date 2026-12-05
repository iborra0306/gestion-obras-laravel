@use('App\Support\Formato')
@use('App\Services\ResumenFinanciero', 'R')

<x-layout titulo="Gasto">
    <x-cabecera :titulo="$gasto->codigo" subtitulo="Ficha de gasto">
        <x-boton :href="route('gastos.edit', $gasto->id)">Editar</x-boton>
    </x-cabecera>

    <x-tarjeta titulo="Datos">
        <dl>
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

    @include('bitacoras.observaciones', ['modelo' => $gasto, 'tipo' => 'gastos'])
</x-layout>