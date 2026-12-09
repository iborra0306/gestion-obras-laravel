@props(['action', 'metodo' => 'POST', 'boton' => 'Guardar', 'cancelar' => null, 'ficheros' => false, 'compacto' => false])

{{--
    Tarjeta con el formulario: @csrf, el método (PUT, DELETE) y los botones ya están incluidos.
    compacto: sin tarjeta y con el botón en la misma fila (formularios de una línea dentro de otra tarjeta).
--}}
<form method="POST" action="{{ $action }}" @if ($ficheros) enctype="multipart/form-data" @endif
      {{ $attributes->class(['rounded-xl border border-slate-200 bg-white' => ! $compacto]) }}>
    @csrf
    @if (strtoupper($metodo) !== 'POST')
        @method($metodo)
    @endif
    @if ($compacto)
        <div class="flex flex-wrap items-end gap-3 [&>div]:min-w-0 [&>div]:flex-1 [&>div]:basis-40">
            {{ $slot }}
            <x-boton variante="secundario">{{ $boton }}</x-boton>
        </div>
    @else
        <div class="grid gap-5 p-5 sm:grid-cols-2">{{ $slot }}</div>
        <div class="flex justify-end gap-2 rounded-b-xl border-t border-slate-200 bg-slate-50/60 px-5 py-3">
            @if ($cancelar)
                <x-boton :href="$cancelar" variante="secundario">Cancelar</x-boton>
            @endif
            <x-boton>{{ $boton }}</x-boton>
        </div>
    @endif
</form>
