<x-layout titulo="Obra">
    <x-cabecera :titulo="$obra->codigo" subtitulo="Ficha de obra">
        <x-boton :href="route('obras.edit', $obra->id)">Editar</x-boton>
        <x-borrar :action="route('obras.destroy', $obra->id)" preguntar="¿Borrar esta obra?" texto="Borrar" />
    </x-cabecera>

    <x-pestanas :pestanas="$pestanas" :activa="$pestana" />

    @include('obras.pestanas.' . $pestana)
</x-layout>
