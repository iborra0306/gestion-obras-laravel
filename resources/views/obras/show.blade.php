<x-layout titulo="Obra">
    <x-cabecera :titulo="$obra->codigo" subtitulo="Ficha de obra">
        <x-boton :href="route('obras.edit', $obra->id)">Editar</x-boton>
        <x-boton :href="route('gastos.show', $obra->gasto)" variante="secundario">Ficha de Gastos</x-boton>
        <x-borrar :action="route('obras.destroy', $obra->id)" preguntar="¿Borrar esta obra?" texto="Borrar" />
    </x-cabecera>

    <x-pestanas :pestanas="$pestanas" :activa="$pestana" />

    @include('obras.pestanas.' . $pestana)

    @include('bitacoras.observaciones', ['modelo' => $obra, 'tipo' => 'obras'])
    @include('bitacoras.incidencias', ['modelo' => $obra, 'tipo' => 'obras'])
    @include('bitacoras.archivos', ['modelo' => $obra, 'tipo' => 'obras'])
</x-layout>
