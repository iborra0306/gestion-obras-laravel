@php
    $proveedor ??=null;

    $campos = [
        'nombre' => ['Nombre', $proveedor?->nombre],
        'direccion' => ['Dirección', $proveedor?->direccion],
        'telefono' => ['Teléfono', $proveedor?->telefono],
        'correo' => ['Correo', $proveedor?->correo],
        'tipo' => ['Tipo', $proveedor?->tipo],
        'referencia' => ['Referencia', $proveedor?->referencia],
        'documento' => ['Documento', $proveedor?->documento],
        'num_documento' => ['Nº de documento', $proveedor?->num_documento],
    ];
@endphp

@foreach ($campos as $name => [$etiqueta, $valor])
    <x-campo :name="$name" :etiqueta="$etiqueta" :valor="$valor" />
@endforeach