<x-tarjeta titulo="Partes Especialista" :relleno="false">
    <x-slot:acciones>
        <x-boton :href="route('obras.partes-especialista.create', $obra->id)">Nuevo parte de especialista</x-boton>
    </x-slot:acciones>

    <x-tabla :columnas="['Fecha', 'Especialistas', 'Documento', 'Importe', 'Estado de pago', '']" :derecha="['Importe']" vacio="No hay partes de especialistas." plano>
        @foreach ($obra->partesEspecialista as $parte)
            <tr>
                <td>{{ $parte->fecha?->format('d/m/Y') }}</td>
                <td>{{ $parte->especialista->nombre }}</td>
                <td>{{ $parte->documento ?: '—' }}</td>
                <td class="text-right">{{ number_format($parte->importe, 2, ',', '.') }}</td>
                <td>
                    <x-insignia :color="$parte->estado_pago === 'pagado' ? 'verde' : 'ambar'">
                        {{ $parte->estado_pago === 'pagado' ? 'Pagado' : 'Pendiente' }}
                    </x-insignia>
                </td>
                <td class="text-right">
                    <x-borrar :action="route('obras.partes-especialista.destroy', [$obra->id, $parte->id])" pregunta="¿Borrar el parte de especialista?" discreto/>
                </td>
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>
