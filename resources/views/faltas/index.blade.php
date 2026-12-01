<x-layout titulo="Faltas">
    <x-cabecera titulo="Faltas"/>

    <table>
        <tr>
            <th>Trabajador</th>
            <th>Tipo</th>
            <th>Desde</th>
            <th>Hasta</th>
            <th>Días</th>
        </tr>
        @forelse ($faltas as $falta)
            <tr>
                <td>{{ $falta->trabajador->nombre }}</td>
                <td>{{ $falta->tipo_texto }}</td>
                <td>{{ $falta->fecha_inicio->format('d/m/Y') }}</td>
                <td>{{ $falta->fecha_fin->format('d/m/Y') }}</td>
                <td>{{ $falta->dias }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Todavía no hay faltas.</td></tr>
        @endforelse
    </table>

    {{ $faltas->links() }}
</x-layout>