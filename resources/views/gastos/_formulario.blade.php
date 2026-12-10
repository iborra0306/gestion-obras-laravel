@php
    $gasto ??= null;

    $campos = [
        'direccion_obra' => ['Dirección de la obra', $gasto?->direccion_obra],
        'inicio_obra' => ['Inicio obra', $gasto?->inicio_obra],
        'solicitud_obra' => ['Solicitud obra', $gasto?->solicitud_obra],
        'fin_obra' => ['Fin obra', $gasto?->fin_obra],
    ];
@endphp

@foreach ($campos as $name => [$etiqueta, $valor])
    <x-campo :name="$name" :etiqueta="$etiqueta" :valor="$valor" />
@endforeach

<x-casilla name="mandante" etiqueta="Mandante" :marcado="$gasto?->mandante" />
<x-casilla name="gestion_licencia" etiqueta="Gestión licencia" :marcado="$gasto?->gestion_licencia" />
<x-casilla name="pago_icio" etiqueta="Pago ICIO" :marcado="$gasto?->pago_icio" />
