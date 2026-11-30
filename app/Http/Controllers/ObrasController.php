<?php

namespace App\Http\Controllers;

use App\Http\Requests\ObraRequest;
use App\Models\Cliente;
use App\Models\Obra;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ObrasController extends Controller
{
    public function index(): View
    {
        return view('obras.index', ['obras' => Obra::orderBy('codigo')->paginate(15)]);
    }

    public function show(int $id): View
    {
        $obra = Obra::findOrFail($id);
        $cliente = $obra->cliente;

        return view('obras.show', [
            'obra' => $obra,
            'id' => $id,
            'cliente' => $cliente?->nombre_completo ?? '',
        ]);
    }

    public function create(): View
    {
        return view('obras.create', ['clientes' => Cliente::orderBy('apellido')->get()]);
    }

    public function edit(int $id): View
    {

        return view('obras.edit', ['obra' => Obra::findOrFail($id), 'clientes' => Cliente::orderBy('apellido')->get()]);
    }

    public function store(ObraRequest $request): RedirectResponse
    {
        $obra = Obra::create($request->validated());
        $obra->gasto()->create();

        return redirect()->route('obras.index')
            ->with('mensaje', "Obra {$obra->codigo} creada correctamente.");
    }

    public function update(ObraRequest $request, int $id): RedirectResponse
    {
        $obra = Obra::findOrFail($id);
        $obra->update($request->validated());

        return redirect()->route('obras.show', $id)
            ->with('mensaje', "Obra {$obra->codigo} actualizada correctamente.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $obra = Obra::findOrFail($id);
        $obra->delete();

        return redirect()->route('obras.index')
            ->with('mensaje', "Obra {$obra->codigo} eliminado correctamente");
    }
}