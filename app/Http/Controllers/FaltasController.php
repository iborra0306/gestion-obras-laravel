<?php

namespace App\Http\Controllers;

use App\Http\Requests\FaltaRequest;
use App\Models\Falta;
use App\Models\Trabajador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaltasController extends Controller
{
    public function index(): View
    {
        return view('faltas.index', ['faltas' => Falta::with('trabajador')->latest('fecha_inicio')->paginate(15)]);
    }

    public function create(Trabajador $trabajador): View
    {
        return view('faltas.create', ['trabajador' => $trabajador, 'tipos' => Falta::TIPOS,]);
    }

    public function store(FaltaRequest $request, Trabajador $trabajador): RedirectResponse
    {
        $trabajador->faltas()->create($request->validated() + ['user_id' => $request->user()->id]);

        return redirect()->route('trabajadores.show', $trabajador)
            ->with('mensaje', 'Falta registrada.');
    }

    public function destroy(Trabajador $trabajador, Falta $falta): RedirectResponse
    {
        abort_unless($falta->trabajador_id === $trabajador->id, 404);

        $falta->delete();

        return redirect()->route('trabajadores.show', $trabajador)
            ->with('mensaje', 'Falta borrado.');
    }
}
