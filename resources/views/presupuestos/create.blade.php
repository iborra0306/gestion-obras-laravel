<x-layout titulo="Nuevo Presupuesto">
    <x-cabecera titulo="Nuevo presupuesto"/>
    <x-formulario :action="route('presupuestos.store')" :cancelar="route=('presupuestos.show')" class="mt-4">
        @include('presupuestos._formulario')
    </x-formulario>
</x-layout>