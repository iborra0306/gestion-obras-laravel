@props(['titulo', 'subtitulo' => null, 'codigo' => null, 'migas' => []])

{{--
    Título de la página; el contenido (botones) se coloca a la derecha.
    Opcionales: :migas="['Obras' => route('obras.index')]" (ruta de vuelta), codigo="OBR0007" (etiqueta)
    y el slot <x-slot:insignias> para el estado.
--}}
<div class="space-y-3">
    @if ($migas)
        <p class="text-sm text-slate-500">
            @foreach ($migas as $texto => $url)
                <a href="{{ $url }}" class="font-medium text-amber-700 hover:text-amber-800 hover:underline">{{ $texto }}</a> /
            @endforeach
            <span>{{ $codigo ?? $titulo }}</span>
        </p>
    @endif

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-2">
            @if ($codigo || isset($insignias))
                <div class="flex flex-wrap items-center gap-2">
                    @if ($codigo)
                        <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">{{ $codigo }}</span>
                    @endif
                    {{ $insignias ?? '' }}
                </div>
            @endif
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-[1.75rem]">{{ $titulo }}</h1>
            @if ($subtitulo)
                <p class="text-sm text-slate-600">{{ $subtitulo }}</p>
            @endif
        </div>
        @if ($slot->isNotEmpty())
            <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>
        @endif
    </div>
</div>
