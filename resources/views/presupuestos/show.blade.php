<x-layout :titulo="$presupuesto->codigo">
    <x-cabecera :titulo="$presupuesto->codigo" subtitulo="Presupuesto" :migas="['Presupuestos' => route('presupuestos.index')]">
        <x-slot:insignias>
            <x-insignia :color="$presupuesto->estado === 'aprobado' ? 'verde' : 'gris'">{{ $presupuesto->estado === 'aprobado' ? 'Aprobado' : 'No aprobado' }}</x-insignia>
        </x-slot:insignias>
        <x-boton :href="route('presupuestos.edit', $presupuesto->id)" variante="secundario">Modificar</x-boton>
        <x-borrar :action="route('presupuestos.destroy', $presupuesto->id)" />
    </x-cabecera>

    <div class="grid items-start gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-tarjeta titulo="Datos">
                <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-3">
                    <x-dato etiqueta="Cliente">{{ $presupuesto->cliente->nombre_completo }}</x-dato>
                    <x-dato etiqueta="Fecha">{{ $presupuesto->fecha?->format('d/m/Y') }}</x-dato>
                    <x-dato etiqueta="Estado">{{ $presupuesto->estado === 'aprobado' ? 'Aprobado' : 'No aprobado' }}</x-dato>
                    <x-dato etiqueta="Proveedores">{{ $presupuesto->proveedores->pluck('nombre')->join(', ') }}</x-dato>
                    <x-dato etiqueta="Especialistas">{{ $presupuesto->especialistas->pluck('nombre')->join(', ') }}</x-dato>
                </dl>
            </x-tarjeta>

            <x-tarjeta titulo="Líneas" :contador="$presupuesto->lineas->count()" :relleno="false">
                <x-tabla :columnas="['Descripción', 'Uds.', 'Precio', 'Total', '']" :derecha="['Uds.', 'Precio', 'Total']" vacio="Todavía no hay líneas." plano>
                    @foreach ($presupuesto->lineas as $linea)
                        <tr>
                            <td>{{ $linea->descripcion }}</td>
                            <td class="text-right tabular-nums">{{ $linea->uds }}</td>
                            <td class="text-right tabular-nums">{{ number_format($linea->precio, 2, ',', '.') }}</td>
                            <td class="text-right tabular-nums">{{ number_format($linea->uds * $linea->precio, 2, ',', '.') }}</td>
                            <td class="text-right">
                                <x-borrar :action="route('presupuestos.lineas.destroy', [$presupuesto->id, $linea->id])" texto="Quitar" discreto />
                            </td>
                        </tr>
                    @endforeach
                </x-tabla>

                <div class="border-t border-slate-200 bg-slate-50/60 p-5">
                    <h3 class="mb-3 text-sm font-semibold text-slate-900">Añadir línea</h3>
                    <x-formulario :action="route('presupuestos.lineas.store', $presupuesto->id)" boton="Añadir línea" compacto>
                        <x-campo name="descripcion" etiqueta="Descripción" />
                        <x-campo name="uds" etiqueta="Uds." type="number" />
                        <x-campo name="precio" etiqueta="Precio" type="number" step="0.01" min="0" />
                    </x-formulario>
                </div>
            </x-tarjeta>
        </div>

        <aside class="space-y-6">
            <x-tarjeta titulo="Importes">
                <dl class="space-y-2.5 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-600">Base imponible</dt>
                        <dd class="tabular-nums">{{ number_format($presupuesto->base_imponible, 2, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-600">IVA</dt>
                        <dd class="tabular-nums">{{ number_format($presupuesto->cuota_iva, 2, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-baseline justify-between gap-4 border-t border-slate-200 pt-3">
                        <dt class="font-semibold">Total</dt>
                        <dd class="text-2xl font-bold tabular-nums">{{ number_format($presupuesto->total, 2, ',', '.') }} €</dd>
                    </div>
                </dl>
            </x-tarjeta>

            @include('bitacoras.observaciones', ['modelo' => $presupuesto, 'tipo' => 'presupuestos'])
            @include('bitacoras.incidencias', ['modelo' => $presupuesto, 'tipo' => 'presupuestos'])
            @include('bitacoras.archivos', ['modelo' => $presupuesto, 'tipo' => 'presupuestos'])
        </aside>
    </div>
</x-layout>
