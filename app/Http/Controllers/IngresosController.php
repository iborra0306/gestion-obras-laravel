<?php

namespace App\Http\Controllers;

use App\Http\Requests\IngresoRequest;
use App\Models\Ingreso;
use App\Models\Obra;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IngresosController extends Controller
{
    public function create(Obra $obra): View
    {
        return view('ingresos.create', [
            'obra' => $obra,
            'ingreso' => Ingreso::orderBy('id')->get(),
        ]);
    }

    public function store(IngresoRequest $request, Obra $obra): RedirectResponse
    {
        $obra->ingresos()->create($request->validated() + ['user_id' => $request->user()->id]);

        return redirect()->route('obras.show', [$obra->id, 'pestana' => 'ingresos'])
            ->with('mensaje', 'Ingreso registrado.');
    }

    public function destroy(Obra $obra, Ingreso $ingreso): RedirectResponse
    {
        abort_if($ingreso->obra_id !== $obra->id, 404);
        $ingreso->delete();

        return redirect()->route('obras.show', [$obra->id, 'pestanas' => 'ingresos'])
            ->with('mensaje', 'Ingreso borrado.');
    }
}
