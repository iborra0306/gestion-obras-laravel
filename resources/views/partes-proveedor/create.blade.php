<x-layout titulo="Nuevo parte de proveedor">
    <x-cabecera titulo="Nuevo parte de proveedor" :subtitulo="$obra->codigo"/>

    <x-formulario :action="route('obras.partes-proveedor.store', $obra->id)" :cancelar="route('obras.show', [$obra->id, 'pestana' => 'partes-proveedor'])" class="mt-4">
        <x-selector name="proveedor_id" etiqueta="Proveedor" :opciones="$proveedor->pluck('nombre', 'id')" />
            <x-campo name="importe" etiqueta="Importe" type="number" step="0.01" min="0" />
            <x-selector name="estado_pago" etiqueta="Estado de pago" :opciones="['pendiente' => 'Pendiente', 'pagado' => 'Pagado']" />
            <x-campo name="fecha" etiqueta="Fecha" type="date" />
            <x-campo name="descripcion" etiqueta="Descripción" />
            <x-campo name="documento" etiqueta="Documento" />
    </x-formulario>
</x-layout>
