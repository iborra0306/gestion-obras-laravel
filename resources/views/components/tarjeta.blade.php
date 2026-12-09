@props(['titulo' => null, 'contador' => null, 'relleno' => true])

{{-- :contador muestra "· N" junto al título; :relleno="false" quita el margen interior (para tablas a sangre). --}}
<section {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl border border-slate-200 bg-white']) }}>
    @if ($titulo || isset($acciones))
        <header class="flex items-center justify-between gap-4 border-b border-slate-200 px-5 py-3">
            <h2 class="text-[15px] font-semibold text-slate-900">
                {{ $titulo }}
                @if ($contador !== null)
                    <span class="font-medium text-slate-500">· {{ $contador }}</span>
                @endif
            </h2>
            @isset($acciones)
                <div class="flex items-center gap-2">{{ $acciones }}</div>
            @endisset
        </header>
    @endif
    <div @class(['p-5' => $relleno])>{{ $slot }}</div>
</section>
