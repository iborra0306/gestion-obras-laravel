@props(['name', 'etiqueta', 'opciones' => [], 'marcadas' => []])

{{-- $opciones: [valor => texto], por ejemplo $proveedores->pluck('nombre', 'id').
     $marcadas: lista de ids ya marcados. El name va SIN corchetes: el componente añade []. --}}
@php
    $id = str_replace('.', '_', $name);
    $conError = $errors->has($name) || $errors->has($name . '.*');
    $seleccion = array_map('strval', old($name, $marcadas));
@endphp

<fieldset {{ $attributes->merge(['class' => 'sm:col-span-2']) }}
          @if ($conError) aria-invalid="true" aria-describedby="{{ $id }}_error" @endif>
    <legend class="block text-sm font-medium text-slate-700">{{ $etiqueta }}</legend>

    <div @class([
        'mt-2 flex flex-wrap gap-x-6 gap-y-2 rounded-md bg-white px-3 py-3 shadow-sm ring-1 ring-inset',
        'ring-slate-300' => ! $conError,
        'ring-red-400' => $conError,
    ])>
        @forelse ($opciones as $valor => $texto)
            <label for="{{ $id }}_{{ $valor }}" class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input id="{{ $id }}_{{ $valor }}" type="checkbox" name="{{ $name }}[]" value="{{ $valor }}"
                       @checked(in_array((string) $valor, $seleccion, true))
                       class="size-4 rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                {{ $texto }}
            </label>
        @empty
            <p class="text-sm text-slate-500">No hay opciones todavía.</p>
        @endforelse
    </div>

    @if ($conError)
        <p id="{{ $id }}_error" class="mt-1 text-sm text-red-600">{{ $errors->first($name) ?: $errors->first($name . '.*') }}</p>
    @endif
</fieldset>
