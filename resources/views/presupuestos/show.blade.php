<x-layout :titulo="$presupuesto->codigo">
    <x-cabecera :titulo="$presupuesto->codigo" subtitulo="Presupuesto">
        <x-boton :href="route('presupuestos.edit', $presupuesto->id)" variantes="secudario">Modificar</x-boton>
        <x-borrar :action="route('presupuestos.destroy', $presupuesto->id)"/>
    </x-cabecera>

    <x-tarjeta class="mt-4">
        <dl class="grid gap-4 sm:grid-cols-2">
            <x-dato etiqueta="Cliente">{{ $presupuesto->cliente->nombre_completo }}</x-dato>
            <x-dato etiqueta="Fecha">{{ $presupuesto->fecha }}</x-dato>
            <x-dato etiqueta="Estado">{{ $presupuesto->estado === 'aprobado' ? 'Aprobado' : 'No aprobado' }}</x-dato>
            <x-dato etiqueta="Proveedores">{{ $presupuesto->proveedores->pluck('nombre')->join(', ') }}</x-dato>
            <x-dato etiqueta="Especialistas">{{ $presupuesto->especialistas->pluck('nombre')->join(', ') }}</x-dato>
        </dl>
    </x-tarjeta>
</x-layout>