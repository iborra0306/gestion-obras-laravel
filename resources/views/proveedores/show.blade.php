<x-layout titulo="Proveedor">
    <x-cabecera :titulo="$proveedor->nombre" subtitulo="Ficha de proveedor" :codigo="$proveedor->codigo" :migas="['Proveedores' => route('proveedores.index')]">
        <x-boton :href="route('proveedores.edit', $proveedor->id)">Editar</x-boton>
        <x-borrar :action="route('proveedores.destroy', $proveedor->id)" pregunta="¿Borrar este proveedor?" texto="Borrar" />
    </x-cabecera>

    <div class="grid items-start gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-tarjeta titulo="Datos">
                <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-3">
                    <x-dato etiqueta="Código">{{ $proveedor->codigo }}</x-dato>
                    <x-dato etiqueta="Nombre">{{ $proveedor->nombre }}</x-dato>
                    <x-dato etiqueta="Dirección">{{ $proveedor->direccion }}</x-dato>
                    <x-dato etiqueta="Teléfono">{{ $proveedor->telefono }}</x-dato>
                    <x-dato etiqueta="Correo">{{ $proveedor->correo }}</x-dato>
                    <x-dato etiqueta="Tipo">{{ $proveedor->tipo }}</x-dato>
                    <x-dato etiqueta="Referencia">{{ $proveedor->referencia }}</x-dato>
                    <x-dato etiqueta="Documento">{{ $proveedor->documento }}</x-dato>
                    <x-dato etiqueta="Nº de documento">{{ $proveedor->num_documento }}</x-dato>
                </dl>
            </x-tarjeta>

            <x-tarjeta titulo="Presupuestos">
                @forelse ($proveedor->presupuestos as $presupuesto)
                    <p><a href="{{ route('presupuestos.show', $presupuesto->id) }}">{{ $presupuesto->codigo }}</a></p>
                @empty
                    <p class="text-slate-500">No hay presupuestos.</p>
                @endforelse
            </x-tarjeta>
        </div>

        <aside class="space-y-6">
            @include('bitacoras.observaciones', ['modelo' => $proveedor, 'tipo' => 'proveedores'])
            @include('bitacoras.archivos', ['modelo' => $proveedor, 'tipo' => 'proveedores'])
        </aside>
    </div>
</x-layout>