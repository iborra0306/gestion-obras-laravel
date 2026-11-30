@php
    $obra ??= null;

    $campos = [
        'descripcion' => ['Descripcion', $obra?->descripcion],
    ];
@endphp

@foreach ($campos as $name => [$etiqueta, $valor])
    <x-campo :name="$name" :etiqueta="$etiqueta" :valor="$valor" />
@endforeach

<x-selector name="cliente_id" etiqueta="Cliente"
          :opciones="$clientes->pluck('nombre_completo', 'id')"
          :valor="$obra->cliente_id ?? null" />
