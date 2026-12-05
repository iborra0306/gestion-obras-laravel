@use('App\Support\Formato')

<x-layout titulo="Trabajador">
    <x-cabecera :titulo="$trabajador->nombre_completo" subtitulo="Ficha de trabajador">
        <x-boton :href="route('trabajadores.edit', $trabajador->id)">Editar</x-boton>
        <x-borrar :action="route('trabajadores.destroy', $trabajador->id)" pregunta="¿Borrar este trabajador?" texto="Borrar" />
    </x-cabecera>

    <x-tarjeta titulo="Datos">
        <dl>
            <x-dato etiqueta="Codigo">{{ $trabajador->codigo }}</x-dato>
            <x-dato etiqueta="Nombre">{{ $trabajador->nombre }}</x-dato>
            <x-dato etiqueta="Apellido">{{ $trabajador->apellido }}</x-dato>
            <x-dato etiqueta="Tipo">{{ $trabajador->tipo }}</x-dato>
            <x-dato etiqueta="Telefono">{{ $trabajador->telefono }}</x-dato>
            <x-dato etiqueta="Coste Hora Estandar">{{ Formato::n($trabajador->coste_hora_estandar) }} €</x-dato>
            <x-dato etiqueta="Horas acumuladas">{{ Formato::n($trabajador->horas_totales) }} h</x-dato>
            <x-dato etiqueta="Coste acumulado">{{ Formato::n($trabajador->total_euros) }} €</x-dato>
        </dl>
    </x-tarjeta>

    <table>
        <tr>
            <th>Tipo</th><th>Desde</th><th>Hasta</th><th>Días</th><th></th>
        </tr>
        @if ($trabajador->faltas->isNotEmpty())
            @foreach ($trabajador->faltas as $falta)
                <tr>
                    <td>{{ $falta->tipo_texto }}</td>
                    <td>{{ $falta->fecha_inicio->format('d/m/Y') }}</td>
                    <td>{{ $falta->fecha_fin->format('d/m/Y') }}</td>
                    <td>{{ $falta->dias }}</td>
                    <td>
                        <x-borrar :action="route('trabajadores.faltas.destroy', [$trabajador, $falta])" preguntar="¿Borrar esta falta?" texto="Borrar" />
                    </td>
                </tr>
            @endforeach
        @else
            <p>Este Trabajador no tiene faltas</p>
        @endif
    </table>

    <x-boton :href="route('trabajadores.faltas.create', $trabajador)">Nueva falta</x-boton>

    @include('bitacoras.observaciones', ['modelo' => $trabajador, 'tipo' => 'trabajadores'])
    @include('bitacoras.archivos', ['modelo' => $trabajador, 'tipo' => 'trabajadores'])
</x-layout>