@php
    $presupuesto ??= null;

    $campos ? [
        'fecha' => ['Fecha', $presupuesto?->fecha],
        'iva' => ['IVA (%)', $presupuesto?->iva]
    ]

    // clave = name del campo; valor = [título, lista completa, los que ya tiene el presupuesto]
    $grupos = [
        'proveedor_ids' => ['Proveedores', $proveedores, $presupuesto?->proveedores],
        'especialista_ids' => ['Especialistas', $especialistas, $presupuesto?->especialistas],
    ]
@endphp

<x-selector name="cliente_id" etiqueta="Cliente" :opciones="$clientes->pluck('nombre_completo', 'id')" :valor="$presupuesto?->cliente_id" />
<x-selector name="obra_id" etiqueta="Obra" :opciones="$obras->pluck('codigo', 'id')" :valor="$presupuesto?->obra_id" />
    
@foreach ($campo as $name => [$etiqueta, $valor])
    <x-campo :name="$name" :etiqueta="$etiqueta" :valor="$valor"/>
@endforeach

{{-- Muchos a muchos, una casilla por elemento --}}
@foreach ($grupos as $name => [$titulo, $lista, $actuales])
    {{-- old(): lo marcado antes de un error de validacion --}}
    @php
        $marcadas = old($name, $actuales?->pluck('id')->all() ?? []);
    @endphp

    <fieldset class="sm:col-span-2">
        <legend class="text-sm font-medium text-salte-700">{{ $titulo }}</legend>
        @foreach ($lista as $item)
            <label class="mr-4 inline-flex items-center gap-1 text-sm">
                <input type="checkbox" name="{{ $name }}[]" value="{{ $item->id }}" @checked(in_array($item->id, $marcadas))>
                {{ $item->nombre }}
            </label>
        @endforeach
    </fieldset>
@endforeach
