@use('App\Support\Formato')

<x-tarjeta titulo="Partes de trabajo" :relleno="false">
    <x-slot:acciones>
        <x-boton :href="route('obras.partes-trabajo.create', $obra->id)">Nuevo parte de trabajo</x-boton>
    </x-slot:acciones>

    <x-tabla :columnas="['Fecha', 'Descripción', 'Trabajadores', 'Horas', 'Coste', '']" :derecha="['Horas', 'Coste']" vacio="No hay partes de trabajo." plano>
        @foreach ($obra->partesTrabajo as $parte)
            <tr>
                <td>{{ $parte->fecha?->format('d/m/Y') }}</td>
                <td>{{ $parte->descripcion }}</td>
                <td>{{ $parte->lineas->map(fn ($l) => $l->trabajador->nombre_completo)->join(', ') }}</td>
                <td class="text-right">{{ Formato::n($parte->lineas->sum('horas')) }}</td>
                <td class="text-right">{{ Formato::n($parte->lineas->sum(fn ($l) => $l->horas * $l->coste_hora)) }}</td>
                <td class="text-right">
                    <x-borrar :action="route('obras.partes-trabajo.destroy', [$obra->id, $parte->id])" pregunta="¿Borrar el parte de trabajo?" discreto />
                </td>
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>
