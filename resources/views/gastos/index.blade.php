<x-layout titulo="Gastos">
    <x-cabecera titulo="Gastos" subtitulo="Gastos registrados">
    </x-cabecera>

    <x-tabla :columnas="['Código', 'Obra', 'Cliente']" vacio="No hay gastos.">
        @foreach ($gastos as $gasto)
            <tr>
                <td><a href="{{ route('gastos.show', $gasto->id) }}">{{ $gasto->codigo }}</a></td>
                <td>{{ $gasto->obra->codigo }}</td>
                <td>{{ $gasto->obra->cliente->nombre_completo }}</td>
            </tr>
        @endforeach

        <x-slot:pie>{{ $gastos->links() }}</x-slot:pie>
    </x-tabla>
</x-layout>