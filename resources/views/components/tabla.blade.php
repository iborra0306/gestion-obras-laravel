@props(['columnas' => [], 'vacio' => 'No hay registros todavía.', 'plano' => false, 'derecha' => []])

{{-- Las filas van en el contenido: <tr><td>...</td></tr>. Sin filas, se muestra el mensaje $vacio. plano: sin marco, para meterla en una x-tarjeta :relleno="false".
     :derecha="['Total']": columnas numéricas, con la cabecera alineada a la derecha como sus valores. --}}
<div @class(['overflow-hidden rounded-xl border border-slate-200 bg-white' => ! $plano])>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm [&_td]:whitespace-nowrap [&_td]:px-4 [&_td]:py-3 [&_tbody_tr:hover]:bg-amber-50/60">
            <thead class="border-b border-slate-200 bg-slate-50">
                <tr>
                    @foreach ($columnas as $columna)
                        <th scope="col" @class(['px-4 py-2.5 text-xs font-semibold uppercase tracking-wide text-slate-500', 'text-right' => in_array($columna, $derecha, true), 'text-left' => ! in_array($columna, $derecha, true)])>{{ $columna }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @if ($slot->isEmpty())
                    <tr>
                        <td colspan="{{ max(count($columnas), 1) }}" class="!py-10 text-center text-slate-500">{{ $vacio }}</td>
                    </tr>
                @else
                    {{ $slot }}
                @endif
            </tbody>
        </table>
    </div>
    @isset($pie)
        <div class="border-t border-slate-200 px-4 py-3">{{ $pie }}</div>
    @endisset
</div>
