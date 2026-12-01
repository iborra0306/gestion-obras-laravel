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
        </dl>
    </x-tarjeta>
</x-layout>