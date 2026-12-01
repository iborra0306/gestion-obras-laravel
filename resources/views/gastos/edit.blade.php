<x-layout titulo="Editar gasto">
    <x-cabecera :titulo="'Editar ' . $gasto->codigo" />

    <x-formulario :action="route('gastos.update', $gasto->id)" metodo="PUT" boton="Guardar cambios" :cancelar="route('gastos.show', $gasto->id)">
        @include('gastos._formulario')
    </x-formulario>
</x-layout>
