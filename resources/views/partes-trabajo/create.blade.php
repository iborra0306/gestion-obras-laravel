<x-layout titulo="Nuevo parte de trabajo">
    <x-cabecera titulo="Nuevo parte de trabajo" :subtitulo="$obra->codigo"/>

    <x-formulario :action="route('obras.partes-trabajo.store', $obra->id)" :cancelar="route('obras.show', [$obra->id, 'pestana' => 'partes-trabajo'])" class="mt-4">
        <x-campo name="fecha" etiqueta="Fecha" type="date" />
        <x-campo name="descripcion" etiqueta="Descripción" />

        {{-- Cuatro filas: lineas[0][...], lineas[1][...]... llegan como un array --}}
        @for ($i = 0; $i < 4; $i++)
            <x-selector :name="'lineas[' . $i . '][trabajador_id]'" etiqueta="Trabajador {{ $i + 1 }}"
                        :opciones="$trabajadores->pluck('nombre_completo', 'id')" />
            <x-campo :name="'lineas[' . $i . '][horas]'" etiqueta="Horas" type="number" />
        @endfor
    </x-formulario>
</x-layout>