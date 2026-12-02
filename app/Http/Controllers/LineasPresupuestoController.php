<?php

namespace App\Http\Controllers;

use App\Http\Requests\LineaPresupuestoRequest;
use App\Models\LineaPresupuesto;
use App\Models\Presupuesto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LineasPresupuestoController extends Controller
{
    public function store(LineaPresupuestoRequest $request, Presupuesto $presupuesto): RedirectResponse
    {
        $presupuesto->lineas()->create($request->validated());
        
        return redirect()->route('presupuestos.show', $presupuesto->id)->with('mensaje', 'Línea añadida.');
    }

    public function destroy(Presupuesto $presupuesto, LineaPresupuesto $linea): RedirectResponse
    {
        $linea->delete();

        return redirect()->route('presupuestos.show', $presupuesto->id)->with('mensaje', 'Línea quitada.');
    }
}
