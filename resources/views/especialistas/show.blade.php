<x-layout titulo="Especialista">
    <x-cabecera :titulo="$especialista->codigo" subtitulo="Ficha de especialista" :migas="['Especialistas' => route('especialistas.index')]">
        <x-boton :href="route('especialistas.edit', $especialista->id)">Editar</x-boton>
        <x-borrar :action="route('especialistas.destroy', $especialista->id)" pregunta="¿Borrar este trabajador?" texto="Borrar" />
    </x-cabecera>

    <div class="grid items-start gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-tarjeta titulo="Datos">
                <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-3">
                    <x-dato etiqueta="Código">{{ $especialista->codigo }}</x-dato>
                    <x-dato etiqueta="Nombre">{{ $especialista->nombre }}</x-dato>
                    <x-dato etiqueta="Tipo">{{ $especialista->tipo }}</x-dato>
                    <x-dato etiqueta="Referencia">{{ $especialista->referencia }}</x-dato>
                    <x-dato etiqueta="Comunicación del parte">{{ $especialista->comunicacion_parte }}</x-dato>
                    <x-dato etiqueta="Teléfono">{{ $especialista->telefono }}</x-dato>
                    <x-dato etiqueta="Notas">{{ $especialista->notas }}</x-dato>
                    <x-dato etiqueta="Correo">{{ $especialista->correo }}</x-dato>
                </dl>
            </x-tarjeta>

            <x-tarjeta titulo="Presupuestos">
                @forelse ($especialista->presupuestos as $presupuesto)
                    <p><a href="{{ route('presupuestos.show', $presupuesto->id) }}">{{ $presupuesto->codigo }}</a></p>
                @empty
                    <p class="text-slate-500">No hay presupuestos.</p>
                @endforelse
            </x-tarjeta>
        </div>

        <aside class="space-y-6">
            @include('bitacoras.observaciones', ['modelo' => $especialista, 'tipo' => 'especialistas'])
            @include('bitacoras.archivos', ['modelo' => $especialista, 'tipo' => 'especialistas'])
        </aside>
    </div>
</x-layout>
