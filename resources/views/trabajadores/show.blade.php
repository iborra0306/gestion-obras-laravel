@use('App\Support\Formato')
@use('App\Models\Falta')

<x-layout titulo="Trabajador">
    <x-cabecera :titulo="$trabajador->nombre_completo" subtitulo="Ficha de trabajador" :codigo="$trabajador->codigo" :migas="['Trabajadores' => route('trabajadores.index')]">
        <x-boton :href="route('trabajadores.edit', $trabajador->id)">Editar</x-boton>
        <x-borrar :action="route('trabajadores.destroy', $trabajador->id)" pregunta="¿Borrar este trabajador?" texto="Borrar" />
    </x-cabecera>

    <div class="grid items-start gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-tarjeta titulo="Datos">
                <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-3">
                    <x-dato etiqueta="Código">{{ $trabajador->codigo }}</x-dato>
                    <x-dato etiqueta="Nombre">{{ $trabajador->nombre }}</x-dato>
                    <x-dato etiqueta="Apellidos">{{ $trabajador->apellido }}</x-dato>
                    <x-dato etiqueta="Tipo">{{ $trabajador->tipo }}</x-dato>
                    <x-dato etiqueta="Teléfono">{{ $trabajador->telefono }}</x-dato>
                    <x-dato etiqueta="Coste/hora estándar">{{ Formato::n($trabajador->coste_hora_estandar) }} €</x-dato>
                    <x-dato etiqueta="Horas acumuladas">{{ Formato::n($trabajador->horas_totales) }} h</x-dato>
                    <x-dato etiqueta="Coste acumulado">{{ Formato::n($trabajador->total_euros) }} €</x-dato>
                </dl>
            </x-tarjeta>

            <x-tarjeta titulo="Faltas" :contador="$trabajador->faltas->count()" :relleno="false">
                <x-slot:acciones>
                    <x-boton :href="route('trabajadores.faltas.create', $trabajador)">Nueva falta</x-boton>
                </x-slot:acciones>

                <x-tabla :columnas="['Tipo', 'Desde', 'Hasta', 'Días', 'Motivo', '']" vacio="Este trabajador no tiene faltas." plano>
                    @foreach ($trabajador->faltas as $falta)
                        <tr>
                            <td><x-insignia :color="Falta::COLORES[$falta->tipo] ?? 'gris'">{{ $falta->tipo_texto }}</x-insignia></td>
                            <td class="tabular-nums">{{ $falta->fecha_inicio->format('d/m/Y') }}</td>
                            <td class="tabular-nums">{{ $falta->fecha_fin->format('d/m/Y') }}</td>
                            <td class="tabular-nums">{{ $falta->dias }}</td>
                            <td class="text-slate-600"><span class="block max-w-[14rem] truncate" title="{{ $falta->motivo }}">{{ $falta->motivo ?: '—' }}</span></td>
                            <td class="text-right">
                                <x-borrar :action="route('trabajadores.faltas.destroy', [$trabajador, $falta])" pregunta="¿Borrar esta falta?" texto="Borrar" discreto />
                            </td>
                        </tr>
                    @endforeach

                    @if ($trabajador->faltas->isNotEmpty())
                        <x-slot:pie>
                            <p class="text-sm text-slate-600">
                                Total: <strong class="text-slate-900">{{ $trabajador->faltas->sum('dias') }} días</strong>
                            </p>
                        </x-slot:pie>
                    @endif
                </x-tabla>
            </x-tarjeta>
        </div>

        <aside class="space-y-6">
            @include('bitacoras.observaciones', ['modelo' => $trabajador, 'tipo' => 'trabajadores'])
            @include('bitacoras.archivos', ['modelo' => $trabajador, 'tipo' => 'trabajadores'])
        </aside>
    </div>
</x-layout>