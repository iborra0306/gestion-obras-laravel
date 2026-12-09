@props(['pestanas' => [], 'activa' => null, 'parametro' => 'pestana'])

{{-- Cada pestaña es un enlace a la misma página con ?pestana=clave: no hace falta JavaScript y cada una tiene su URL. --}}
<nav aria-label="Pestañas" {{ $attributes->merge(['class' => 'rounded-xl bg-slate-100 p-1']) }}>
    <ul class="flex gap-1 overflow-x-auto">
        @foreach ($pestanas as $clave => $texto)
            <li class="shrink-0">
                <a href="{{ request()->fullUrlWithQuery([$parametro => $clave, 'page' => null]) }}"
                   @if ($clave === $activa) aria-current="page" @endif
                   @class([
                       'inline-block whitespace-nowrap rounded-lg px-3.5 py-2 text-sm transition',
                       'bg-white font-semibold text-slate-900 shadow-sm' => $clave === $activa,
                       'font-medium text-slate-600 hover:bg-white/60 hover:text-slate-900' => $clave !== $activa,
                   ])>{{ $texto }}</a>
            </li>
        @endforeach
    </ul>
</nav>
