@use('App\Models\Falta')

<x-layout titulo="Faltas">
    <x-cabecera titulo="Faltas" :subtitulo="$faltas->total() . ' registros'" />

    <x-tabla :columnas="['Trabajador', 'Tipo', 'Desde', 'Hasta', 'Días', 'Motivo']" vacio="Todavía no hay faltas.">
        @foreach ($faltas as $falta)
            <tr>
                <td><a href="{{ route('trabajadores.show', $falta->trabajador_id) }}">{{ $falta->trabajador->nombre_completo }}</a></td>
                <td><x-insignia :color="Falta::COLORES[$falta->tipo] ?? 'gris'">{{ $falta->tipo_texto }}</x-insignia></td>
                <td class="tabular-nums">{{ $falta->fecha_inicio->format('d/m/Y') }}</td>
                <td class="tabular-nums">{{ $falta->fecha_fin->format('d/m/Y') }}</td>
                <td class="tabular-nums">{{ $falta->dias }}</td>
                <td class="text-slate-600"><span class="block max-w-[14rem] truncate" title="{{ $falta->motivo }}">{{ $falta->motivo ?: '—' }}</span></td>
            </tr>
        @endforeach

        @if ($faltas->hasPages())
            <x-slot:pie>{{ $faltas->links() }}</x-slot:pie>
        @endif
    </x-tabla>
</x-layout>
