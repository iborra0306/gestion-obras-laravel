<x-layout titulo="Modificar presupuesto">
    <x-cabecera :titulo="'MOdificar ' . $presupuesto->codigo"/>
    <x-formulario :action="route('presupuestos.update', $presupuesto->id)" metodo="PUT" :cancelar="route('presupuestos.show', $presupuesto->id)" class="mt-4">
        @include('presupuestos._formulario')
    </x-formulario>
</x-layout>