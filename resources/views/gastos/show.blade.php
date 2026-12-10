@use('App\Support\Formato')
@use('App\Services\ResumenFinanciero', 'R')

<x-layout titulo="Gasto">
    <x-cabecera :titulo="$gasto->codigo" subtitulo="Ficha de gasto" :migas="['Seguimiento de gastos' => route('gastos.index')]">
        <x-boton :href="route('gastos.edit', $gasto->id)">Editar</x-boton>
    </x-cabecera>

    <div class="grid items-start gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-tarjeta titulo="Datos">
                <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-3">
                    <x-dato etiqueta="Código">{{ $gasto->codigo }}</x-dato>
                    <x-dato etiqueta="Dirección de la obra">{{ $gasto->direccion_obra }}</x-dato>
                    <x-dato etiqueta="Inicio de la obra">{{ $gasto->inicio_obra?->format('d/m/Y') }}</x-dato>
                    <x-dato etiqueta="Fin de la obra">{{ $gasto->fin_obra?->format('d/m/Y') }}</x-dato>
                    <x-dato etiqueta="Solicitud de la obra">{{ $gasto->solicitud_obra?->format('d/m/Y') }}</x-dato>
                    <x-dato etiqueta="Mandante">{{ $gasto->mandante ? 'Sí' : 'No' }}</x-dato>
                    <x-dato etiqueta="Gestión de licencia">{{ $gasto->gestion_licencia ? 'Sí' : 'No' }}</x-dato>
                    <x-dato etiqueta="Pago ICIO">{{ $gasto->pago_icio ? 'Sí' : 'No' }}</x-dato>
                    <x-dato etiqueta="Presupuesto">{{ $gasto->presupuesto?->codigo ?? 'Sin presupuesto'}}</x-dato>
                    <x-dato etiqueta="Obra"><a href="{{ route('obras.show', $gasto->obra) }}">{{ $gasto->obra->codigo }}</a></x-dato>
                    <x-dato etiqueta="Gastos">{{ Formato::n($r['gastos']) }} €</x-dato>
                    <x-dato etiqueta="Ingresos">{{ Formato::n($r['ingresos']) }} €</x-dato>
                    <x-dato etiqueta="Beneficio real">{{ Formato::n($r['beneficio']) }} €</x-dato>
                    <x-dato etiqueta="Pendiente">{{ Formato::n($r['debe']) }} €</x-dato>
                    <x-dato etiqueta="Estado">{{ R::TEXTO_ESTADO[$r['estado']] }}</x-dato>
                </dl>
            </x-tarjeta>
        </div>

        <aside class="space-y-6">
            @include('bitacoras.observaciones', ['modelo' => $gasto, 'tipo' => 'gastos'])
        </aside>
    </div>
</x-layout>