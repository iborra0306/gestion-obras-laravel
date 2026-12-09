<x-layout :titulo="$presupuesto->codigo">
    <x-cabecera :titulo="$presupuesto->codigo" subtitulo="Presupuesto">
        <x-boton :href="route('presupuestos.edit', $presupuesto->id)" variante="secundario">Modificar</x-boton>
        <x-borrar :action="route('presupuestos.destroy', $presupuesto->id)" />
    </x-cabecera>

    <x-tarjeta class="mt-4">
        <dl class="grid gap-4 sm:grid-cols-2">
            <x-dato etiqueta="Cliente">{{ $presupuesto->cliente->nombre_completo }}</x-dato>
            <x-dato etiqueta="Fecha">{{ $presupuesto->fecha }}</x-dato>
            <x-dato etiqueta="Estado">{{ $presupuesto->estado === 'aprobado' ? 'Aprobado' : 'No aprobado' }}</x-dato>
            <x-dato etiqueta="Proveedores">{{ $presupuesto->proveedores->pluck('nombre')->join(', ') }}</x-dato>
            <x-dato etiqueta="Especialistas">{{ $presupuesto->especialistas->pluck('nombre')->join(', ') }}</x-dato>
            <x-dato etiqueta="Base imponible">{{ number_format($presupuesto->base_imponible, 2, ',', '.') }}</x-dato>
            <x-dato etiqueta="IVA">{{ number_format($presupuesto->cuota_iva, 2, ',', '.') }}</x-dato>
            <x-dato etiqueta="Total">{{ number_format($presupuesto->total, 2, ',', '.') }}</x-dato>
        </dl>
    </x-tarjeta>

    <h2 class="mt-8 mb-3 text-lg font-semibold text-slate-900">Líneas</h2>

    <x-tabla :columnas="['Descripción', 'Uds.', 'Precio', 'Total', '']">
        @foreach ($presupuesto->lineas as $linea)
            <tr>
                <td>{{ $linea->descripcion }}</td>
                <td>{{ $linea->uds }}</td>
                <td>{{ number_format($linea->precio, 2, ',', '.') }}</td>
                <td>{{ number_format($linea->uds * $linea->precio, 2, ',', '.') }}</td>
                <td class="text-right">
                    <x-borrar :action="route('presupuestos.lineas.destroy', [$presupuesto->id, $linea->id])" texto="Quitar" discreto />
                </td>
            </tr>
        @endforeach
    </x-tabla>

    <h2 class="mt-8 mb-3 text-lg font-semibold text-slate-900">Añadir línea</h2>

    <x-formulario :action="route('presupuestos.lineas.store', $presupuesto->id)" boton="Añadir línea">
        <x-campo name="descripcion" etiqueta="Descripción" />
        <x-campo name="uds" etiqueta="Uds." type="number" />
        <x-campo name="precio" etiqueta="Precio" />
    </x-formulario>

    @include('bitacoras.observaciones', ['modelo' => $presupuesto, 'tipo' => 'presupuestos'])
    @include('bitacoras.incidencias', ['modelo' => $presupuesto, 'tipo' => 'presupuestos'])
    @include('bitacoras.archivos', ['modelo' => $presupuesto, 'tipo' => 'presupuestos'])
</x-layout>

