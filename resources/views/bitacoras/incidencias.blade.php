<x-tarjeta titulo="Incidencias" :contador="$modelo->incidencias->count()">
    <x-formulario :action="route('bitacoras.incidencias', [$tipo, $modelo->id])" boton="Añadir" compacto>
        <x-campo name="texto" etiqueta="Nueva incidencia" />
    </x-formulario>

    <ul class="mt-4 space-y-3">
        @forelse ($modelo->incidencias as $nota)
            <li class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2.5">
                <p class="text-sm leading-relaxed">{{ $nota->texto }}</p>
                <p class="mt-1 text-xs text-slate-600">
                    {{ $nota->usuario?->name ?? 'Sin autor' }} · {{ $nota->created_at->format('d/m/Y H:i') }}
                </p>
            </li>
        @empty
            <li class="text-sm text-slate-500">No hay incidencias.</li>
        @endforelse
    </ul>
</x-tarjeta>
