@use('App\Support\Formato')

<x-layout titulo="Presupuestos">
    <x-cabecera titulo="Presupuestos">
        <x-boton :href="route('presupuestos.create')">Nuevo</x-boton>
    </x-cabecera>
    
    <x-tabla :columnas="['Código', 'Fecha', 'Cliente', 'Estado', 'Total']" :derecha="['Total']" class="mt-4">
        @foreach ($presupuestos as $presupuesto)
            <tr>
                <td><a href="{{ route('presupuestos.show', $presupuesto->id) }}">{{ $presupuesto->codigo }}</a></td>
                <td class="tabular-nums">{{ $presupuesto->fecha?->format('d/m/Y') }}</td>
                <td>{{ $presupuesto->cliente->nombre_completo }}</td>
                <td>
                    <x-insignia :color="$presupuesto->estado === 'aprobado' ? 'verde' : 'gris'">
                        {{ $presupuesto->estado === 'aprobado' ? 'Aprobado' : 'No aprobado'}}
                    </x-insignia>
                </td>
                <td class="text-right tabular-nums">{{ Formato::n($presupuesto->total) }} €</td>
            </tr>
        @endforeach
        <x-slot:pie>{{ $presupuestos->links() }}</x-slot:pie>
    </x-tabla>
</x-layout>