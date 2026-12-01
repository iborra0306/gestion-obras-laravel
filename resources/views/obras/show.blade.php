<x-layout titulo="Obra">
    <x-cabecera :titulo="$obra->codigo" subtitulo="Ficha de obra">
        <x-boton :href="route('obras.edit', $obra->id)">Editar</x-boton>
        <x-borrar :action="route('obras.destroy', $obra->id)" preguntar="¿Borrar esta obra?" texto="Borrar" />
    </x-cabecera>

    <x-tarjeta titulo="Datos">
        <dl>
            <x-dato etiqueta="Codigo">{{ $obra->codigo }}</x-dato>
            <x-dato etiqueta="Descripcion">{{ $obra->descripcion }}</x-dato>
            <x-dato etiqueta="Cliente">{{ $obra->cliente->nombre_completo }}</x-dato>
            @if ($obra->gasto)
                <x-dato etiqueta="Gasto"><a href="{{ route('gastos.show', $obra->gasto) }}">Ver gasto</a></x-dato>
            @endif
        </dl>
    </x-tarjeta>
</x-layout>