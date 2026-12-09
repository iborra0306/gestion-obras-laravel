@use('App\Services\ResumenFinanciero', 'R')

<x-layout titulo="Obra">
    <x-cabecera :titulo="$obra->codigo" subtitulo="Ficha de obra" :migas="['Obras' => route('obras.index')]">
        <x-slot:insignias>
            <x-insignia :color="$r['estado'] === 'finalizado' ? 'verde' : 'azul'">{{ R::TEXTO_ESTADO[$r['estado']] }}</x-insignia>
            <x-insignia :color="R::COLOR_PAGO[$r['estado_pago']]">Pago {{ mb_strtolower(R::TEXTO_PAGO[$r['estado_pago']]) }}</x-insignia>
        </x-slot:insignias>
        <x-boton :href="route('obras.edit', $obra->id)">Editar</x-boton>
        <x-boton :href="route('gastos.show', $obra->gasto)" variante="secundario">Ficha de Gastos</x-boton>
        <x-borrar :action="route('obras.destroy', $obra->id)" pregunta="¿Borrar esta obra?" texto="Borrar" />
    </x-cabecera>

    <x-pestanas :pestanas="$pestanas" :activa="$pestana" />

    @include('obras.pestanas.' . $pestana)

    <div class="grid items-start gap-6 lg:grid-cols-3">
        @include('bitacoras.observaciones', ['modelo' => $obra, 'tipo' => 'obras'])
        @include('bitacoras.incidencias', ['modelo' => $obra, 'tipo' => 'obras'])
        @include('bitacoras.archivos', ['modelo' => $obra, 'tipo' => 'obras'])
    </div>
</x-layout>
