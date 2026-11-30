<x-layout titulo="Obras">
    <x-cabecera titulo="Obras" subtitulo="Obras en curso y terminados">
        <x-boton :href="route('obras.create')">Nueva obra</x-boton>
    </x-cabecera>

    <x-tabla :columnas="['Código', 'Descripción', 'Cliente']" vacio="No hay obras.">
        @foreach ($obras as $obra)
            <tr>
                <td><a href="{{ route('obras.show', $obra->id) }}">{{ $obra->codigo }}</a></td>
                <td>{{ $obra->descripcion }}</td>
                <td>{{ $obra->cliente->nombre_completo }}</td>
            </tr>
        @endforeach

        <x-slot:pie>{{ $obras->links() }}</x-slot:pie>
    </x-tabla>
</x-layout>