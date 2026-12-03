<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParteTrabajoRequest;
use App\Models\Obra;
use App\Models\ParteTrabajo;
use App\Models\Trabajador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartesTrabajoController extends Controller
{
    public function create(Obra $obra): View
    {
        return view('partes-trabaajo.create', [
            'obra' => $obra,
            'trabajadores' => Trabajador::orderBy('apellido')->get(),
        ]);
    }

    public function store(ParteTrabajoRequest $request, Obra $obra): RedirectResponse
    {
        $parte = $obra->partesTrabajo()->create([
            'fecha' => $request->validate('fecha'),
            'descripcion' => $request->validated('descripcion'),
            'user_id' => $request->user()->id,
        ]);

        foreach ($request->validated('lineas', []) as $linea) {
            $parte->lineas()->create($linea);
        }

        return redirect()->route('obras.show', [$obra->id, 'pestana' => 'partes-trabajo'])
            ->with('mensaje', 'PArte de trabajo registrado.');
    }

    public function destroy(Obra $obra, ParteTrabajo $parte): RedirectResponse
    {
        abort_if($parte->obra_id !== $parte->id, 404);

        $parte->delete();

        return redirect()->route('obras.show', [$parte->id, 'pestana' => 'partes.trabajo']);
    }
}
