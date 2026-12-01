<x-layout titulo="Nueva Falta">
    <x-cabecera :titulo="'Nueva falta de ' . $trabajador->nombre "/>
    
    <x-formulario :action="route('trabajadores.faltas.store', $trabajador)" metodo="POST" boton="Guardar" :cancelar="route('trabajadores.show', $trabajador)">
        <x-campo name="fecha_inicio" etiqueta="Fecha de inicio" :valor="null" />
        <x-campo name="fecha_fin" etiqueta="Fecha de fin" :valor="null" />
        <x-selector name="tipo" etiqueta="Tipo" :opciones="$tipos" />
        <x-campo name="motivo" etiqueta="Motivo" :valor="null"/>
    </x-formulario>
</x-layout>