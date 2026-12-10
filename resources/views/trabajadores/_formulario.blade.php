@php
    $trabajador ??= null;

    $campos = [
        'nombre' => ['Nombre', $trabajador?->nombre],
        'apellido' => ['Apellidos', $trabajador?->apellido],
        'tipo'  => ['Tipo', $trabajador?->tipo],
        'telefono'  => ['Teléfono', $trabajador?->telefono],
    ];
@endphp

@foreach ($campos as $name => [$etiqueta, $valor])
    <x-campo :name="$name" :etiqueta="$etiqueta" :valor="$valor" />
@endforeach

<x-campo name="coste_hora_estandar" etiqueta="Coste/hora estándar (€)" type="number" step="0.01" min="0" :valor="$trabajador?->coste_hora_estandar" />