@use('App\Support\Formato')
@use('App\Services\ResumenFinanciero', 'R')

<x-layout titulo="Obras">
    <x-cabecera titulo="Obras" subtitulo="Obras en curso y terminados">
        <x-boton :href="route('obras.create')">Nueva obra</x-boton>
    </x-cabecera>

    <x-tabla :columnas="['Código', 'Descripción', 'Cliente', 'Total', 'Estado de pago', 'Salud de la obra']" :derecha="['Total']" vacio="No hay obras.">
        @foreach ($obras as $obra)
            @php $r = $resumenes[$obra->id]; @endphp
            <tr>
                <td><a href="{{ route('obras.show', $obra->id) }}">{{ $obra->codigo }}</a></td>
                <td>{{ $obra->descripcion }}</td>
                <td>{{ $obra->cliente->nombre_completo }}</td>
                <td class="text-right tabular-nums">{{ Formato::n($r['total']) }} €</td>
                <td><x-insignia :color="R::COLOR_PAGO[$r['estado_pago']]">{{ R::TEXTO_PAGO[$r['estado_pago']] }}</x-insignia></td>
                <td><x-insignia :color="$r['salud']">{{ R::TEXTO_SALUD[$r['salud']] }}</x-insignia></td>
            </tr>
        @endforeach

        <x-slot:pie>{{ $obras->links() }}</x-slot:pie>
    </x-tabla>
</x-layout>