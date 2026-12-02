@php
    $presupuesto ??= null;

    $campos = [
        'fecha'          => ['Fecha', $presupuesto?->fecha, 'date'],
        'iva'            => ['IVA (%)', $presupuesto?->iva, 'number'],
        'nombre_cliente' => ['Nombre del cliente', $presupuesto?->nombre_cliente, 'text'],
        'nif'            => ['NIF', $presupuesto?->nif, 'text'],
        'direccion'      => ['Dirección', $presupuesto?->direccion, 'text'],
        'telefono'       => ['Teléfono', $presupuesto?->telefono, 'text'],
    ];
@endphp

<x-selector name="cliente_id" etiqueta="Cliente" :opciones="$clientes->pluck('nombre_completo', 'id')" :valor="$presupuesto?->cliente_id" />
<x-selector name="obra_id" etiqueta="Obra" :opciones="$obra->pluck('codigo', 'id')" :valor="$presupuesto?->obra_id" />
<x-selector name="estado" etiqueta="Estado" :opciones="['aprobado' => 'Aprobado', 'no_aprobado' => 'No aprobado']" :valor="$presupuesto?->estado" />

@foreach ($campos as $name => [$etiqueta, $valor, $type])
    <x-campo :name="$name" :etiqueta="$etiqueta" :valor="$valor" :type="$type" />
@endforeach

<x-casillas name="proveedor_ids" etiqueta="Proveedores"
            :opciones="$proveedores->pluck('nombre', 'id')"
            :marcadas="$presupuesto?->proveedores->pluck('id')->all() ?? []" />

<x-casillas name="especialista_ids" etiqueta="Especialistas"
            :opciones="$especialistas->pluck('nombre', 'id')"
            :marcadas="$presupuesto?->especialistas->pluck('id')->all() ?? []" />

