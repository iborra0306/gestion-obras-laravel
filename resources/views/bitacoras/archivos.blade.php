<x-tarjeta titulo="Archivos" :contador="$modelo->archivos->count()">
    <x-formulario :action="route('bitacoras.archivos', [$tipo, $modelo->id])" :ficheros="true" boton="Subir" compacto>
        <x-campo name="archivo" etiqueta="Fichero" type="file" />
    </x-formulario>

    <ul class="mt-4 divide-y divide-slate-100">
        @forelse ($modelo->archivos as $archivo)
            <li class="flex items-center justify-between gap-3 py-2.5">
                <a href="{{ route('archivos.descarga', $archivo->id) }}" class="truncate text-sm font-medium text-amber-700 hover:text-amber-800 hover:underline">{{ $archivo->nombre_archivo }}</a>
                <x-borrar :action="route('archivos.destroy', $archivo->id)" pregunta="¿Borrar el archivo?" discreto/>
            </li>
        @empty
            <li class="py-1 text-sm text-slate-500">No hay archivos.</li>
        @endforelse
    </ul>
</x-tarjeta>
