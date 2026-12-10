<x-tarjeta titulo="Partes Proveedores" :relleno="false">
    <x-slot:acciones>
        <x-boton :href="route('obras.partes-proveedor.create', $obra->id)">Nuevo parte de proveedor</x-boton>
    </x-slot:acciones>

    <x-tabla :columnas="['Fecha', 'Proveedores', 'Documento', 'Importe', 'Estado de pago', '']" :derecha="['Importe']" vacio="No hay partes de proveedores." plano>
        @foreach ($obra->partesProveedor as $parte)
            <tr>
                <td>{{ $parte->fecha?->format('d/m/Y') }}</td>
                <td>{{ $parte->proveedor->nombre }}</td>
                <td>{{ $parte->documento ?: '—' }}</td>
                <td class="text-right">{{ number_format($parte->importe, 2, ',', '.') }}</td>
                <td>
                    <x-insignia :color="$parte->estado_pago === 'pagado' ? 'verde' : 'ambar'">
                        {{ $parte->estado_pago === 'pagado' ? 'Pagado' : 'Pendiente' }}
                    </x-insignia>
                </td>
                <td class="text-right">
                    <x-borrar :action="route('obras.partes-proveedor.destroy', [$obra->id, $parte->id])" pregunta="¿Borrar el parte de proveedor?" discreto/>
                </td>
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>
