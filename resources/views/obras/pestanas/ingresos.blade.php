<x-tarjeta titulo="Ingresos" :relleno="false">
    <x-slot:acciones>
        <x-boton :href="route('obras.ingresos.create', $obra->id)">Nuevo ingreso</x-boton>
    </x-slot:acciones>

    <x-tabla :columnas="['Código', 'Fecha', 'Tipo', 'Importe', '']" :derecha="['Importe']" vacio="No hay ingresos." plano>
        @foreach ($obra->ingresos as $ingreso)
            <tr>
                <td>{{ $ingreso->codigo }}</td>
                <td>{{ $ingreso->fecha?->format('d/m/Y') }}</td>
                <td>{{ $ingreso->tipo }}</td>
                <td class="text-right">{{ number_format($ingreso->importe, 2, ',', '.') }}</td>
                <td class="text-right">
                    <x-borrar :action="route('obras.ingresos.destroy', [$obra->id, $ingreso->id])" pregunta="¿Borrar el ingreso?" discreto />
                </td>
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>