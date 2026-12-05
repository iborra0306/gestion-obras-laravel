<x-tarjeta titulo="Archivos">
    <x-formulario :action="route('bitacoras.archivos', [$tipo, $modelo->id])" :ficheros="true" boton="Subir">
        <x-campo name="archivo" etiqueta="Fichero" type="file" />
    </x-formulario>

    <ul class="mt-4 space-y-2">
        @forelse ($modelo->archivos as $archivo)
            <li class="flex items-center justify-between gap-3">
                <a href="{{ route('archivos.descarga', $archivo->id) }}">{{ $archivo->nombre_archivo }}</a>
                <x-borrar :action="route('archivos.destroy', $archivo->id)" pregunta="¿Borrar el archivo?" discreto/>
            </li>
        @empty
            <li class="text-sm text-slate-500">No hay archivos.</li>
        @endforelse
    </ul>
</x-tarjeta>
