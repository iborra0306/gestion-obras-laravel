@props(['action', 'pregunta' => '¿Seguro que quieres borrarlo? No se puede deshacer.', 'texto' => 'Borrar', 'discreto' => false])

<form method="POST" action="{{ $action }}" data-pregunta="{{ $pregunta }}" onsubmit="return confirm(this.dataset.pregunta)" class="inline">
    @csrf
    @method('DELETE')
    @if ($discreto)
        <button type="submit" class="text-sm font-semibold text-red-700 hover:text-red-800 hover:underline">{{ $texto }}</button>
    @else
        <x-boton variante="peligro">{{ $texto }}</x-boton>
    @endif
</form>
