<x-layout titulo="Nuevo ingreso">
    <x-cabecera titulo="Nuevo ingreso" :subtitulo="$obra->codigo" />

    <x-formulario :action="route('obras.ingresos.store', $obra->id)" :cancelar="route('obras.show', [$obra->id, 'pestana' => 'ingreoss'])" class="mt-4">
        <x-campo name="importe" etiqueta="Importe" type="number" step="0.01" min="0" />
        <x-campo name="tipo" etiqueta="Tipo" />
        <x-campo name="fecha" etiqueta="Fecha" type="date"/>
        <x-campo name="documento" etiqueta="Documento" />
        <x-campo name="num_documento" etiqueta="Num. Documento" />
    </x-formulario>
</x-layout>