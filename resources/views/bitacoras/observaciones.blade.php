<x-tarjeta titulo="Observaciones" :contador="$modelo->observaciones->count()">
    <x-formulario :action="route('bitacoras.observaciones', [$tipo, $modelo->id])" boton="Añadir" compacto>
        <x-campo name="texto" etiqueta="Nueva observación" />
    </x-formulario>

    <ul class="mt-4 space-y-3">
        @forelse ($modelo->observaciones as $nota)
            <li class="rounded-lg bg-slate-50 px-3 py-2.5">
                <p class="text-sm leading-relaxed">{{ $nota->texto }}</p>
                <p class="mt-1 text-xs text-slate-500">
                    {{ $nota->usuario?->name ?? 'Sin autor' }} · {{ $nota->created_at->format('d/m/Y H:i') }}
                </p>
            </li>
        @empty
            <li class="text-sm text-slate-500">No hay observaciones.</li>
        @endforelse
    </ul>
</x-tarjeta>
