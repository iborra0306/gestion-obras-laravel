<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParteEspecialistaRequest;
use App\Models\Especialista;
use App\Models\Obra;
use App\Models\ParteEspecialista;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartesEspecialistaController extends Controller
{
    public function create(Obra $obra): View
    {
        return view('partes-especialista.create', [
            'obra' => $obra,
            'especialista' => Especialista::orderBy('nombre')->get(),
        ]);
    }

    public function store(ParteEspecialistaRequest $request, Obra $obra): RedirectResponse
    {
        $obra->partesEspecialista()->create($request->validated() + ['user_id' => $request->user()->id]);

        return redirect()->route('obras.show', [$obra->id, 'pestana' => 'partes-especialista'])
            ->with('mensaje', 'Parte de especialista registrado.');
    }

    public function destroy(Obra $obra, ParteEspecialista $parte): RedirectResponse
    {
        abort_if($parte->obra_id !== $obra->id, 404);
        $parte->delete();

        return redirect()->route('obras.show', [$obra->id, 'pestana' => 'partes-especialista'])
            ->with('mensaje', 'Parte de especialista borrado.');
    }
}
