<?php

namespace App\Http\Controllers;

use App\Http\Requests\GastoRequest;
use App\Models\Gasto;
use App\Services\ResumenFinanciero;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GastosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('gastos.index', ['gastos' => Gasto::orderBy('codigo')->paginate(15)]);
    }
    
    /**
     * Display the specified resource.
     */
    public function show(int $id, ResumenFinanciero $resumen): View
    {
        $gasto = Gasto::findOrFail($id);

        $gasto->load(['archivos']);

        return view('gastos.show', [
            'gasto' => $gasto,
            'r' => $resumen->obra($gasto->obra)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View
    {
        return view('gastos.edit', ['gasto' => Gasto::findOrFail($id)]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GastoRequest $request, string $id): RedirectResponse
    {
        $gasto = Gasto::findOrFail($id);
        $gasto->update($request->validated());

        return redirect()->route('gastos.show', $id)
            ->with('mensaje', "Gasto {$gasto->codigo} actualizado correctamente.");
    }
}
