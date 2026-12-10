<x-layout titulo="Cliente">
    <x-cabecera :titulo="$cliente->nombre_completo" subtitulo="Ficha de cliente" :codigo="$cliente->codigo" :migas="['Clientes' => route('clientes.index')]">
        <x-boton :href="route('clientes.edit', $cliente->id)">Editar</x-boton>
        <x-borrar :action="route('clientes.destroy', $cliente->id)" pregunta="¿Borrar este cliente?" texto="Borrar" />
    </x-cabecera>

    <div class="grid items-start gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-tarjeta titulo="Datos">
                <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-3">
                    <x-dato etiqueta="Código">{{ $cliente->codigo }}</x-dato>
                    <x-dato etiqueta="NIF">{{ $cliente->nif }}</x-dato>
                    <x-dato etiqueta="Dirección">{{ $cliente->direccion }}</x-dato>
                    <x-dato etiqueta="Código postal">{{ $cliente->codPostal }}</x-dato>
                    <x-dato etiqueta="Teléfono">{{ $cliente->telefono }}</x-dato>
                </dl>
            </x-tarjeta>
        </div>

        <aside class="space-y-6">
            @include('bitacoras.observaciones', ['modelo' => $cliente, 'tipo' => 'clientes'])
        </aside>
    </div>
</x-layout>
