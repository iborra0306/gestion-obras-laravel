@props(['etiqueta', 'tono' => 'neutro'])

<div class="rounded-xl border border-slate-200 bg-white px-4 py-3.5">
    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ $etiqueta }}</p>
    <p @class([
        'mt-1.5 text-xl font-bold tabular-nums sm:text-2xl',
        'text-slate-900' => $tono === 'neutro',
        'text-emerald-700' => $tono === 'positivo',
        'text-red-700' => $tono === 'negativo',
    ])>{{ $slot }}</p>
</div>
