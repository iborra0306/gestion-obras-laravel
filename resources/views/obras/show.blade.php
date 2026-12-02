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

    <x-formulario :action="route('obras.vincular-presupuesto', $obra->id)" boton="Vincular" class="mt-4">
        <x-selector name="presupuesto_id" etiqueta="Presupuesto libre" :opciones="$libres->pluck('codigo', 'id')" />
    </x-formulario>

    <h2 class="mt-8 mb-3 text-lg font-semibold text-slate-900">Presupuestos</h2>

    <x-tabla :columnas="['Código', 'Fecha', 'Estado']">
        @foreach ($obra->presupuestos as $presupuesto)
            <tr>
                <td><a href="{{ route('presupuestos.show', $presupuesto->id) }}">{{ $presupuesto->codigo }}</a></td>
                <td>{{ $presupuesto->fecha }}</td>
                <td>{{ $presupuesto->estado === 'aprobado' ? 'Aprobado' : 'No aprobado' }}</td>
            </tr>
        @endforeach
    </x-tabla>
</x-layout>