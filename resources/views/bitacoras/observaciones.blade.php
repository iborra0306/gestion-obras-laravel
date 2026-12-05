<x-tarjeta titulo="Observaciones">
    <x-formulario :action="route('bitacoras.observaciones', [$tipo, $modelo->id])" boton="Añadir">
        <x-campo name="texto" etiqueta="Nueva observación" />
    </x-formulario>

    <ul class="mt-4 space-y-3">
        @forelse ($modelo->observaciones as $nota)
            <li>
                <p>{{ $nota->texto }}</p>
                <p class="text-xs text-slate-500">
                    {{ $nota->usuario?->name ?? 'Sin autor' }} - {{ $nota->created_at->format('d/m/Y H:i') }}
                </p>
            </li>
        @empty
            <li class="text-sm text-slate-500">No hay observaciones.</li>
        @endforelse
    </ul>
</x-tarjeta>