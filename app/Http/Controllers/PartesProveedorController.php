<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParteProveedorRequest;
use App\Models\Obra;
use App\Models\ParteProveedor;
use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartesProveedorController extends Controller
{
    public function create(Obra $obra): View
    {
        return view('partes-proveedor.create', [
            'obra' => $obra,
            'proveedor' => Proveedor::orderBy('nombre')->get(),
        ]);
    }

    public function store(ParteProveedorRequest $request, Obra $obra): RedirectResponse
    {
        $obra->partesProveedor()->create($request->validated() + ['user_id' => $request->user()->id]);

        return redirect()->route('obras.show', [$obra->id, 'pestana' => 'partes-proveedor'])
            ->with('mensaje', 'Parte de proveedor registrado.');
    }

    public function destroy(Obra $obra, ParteProveedor $parte): RedirectResponse
    {
        abort_if($parte->obra_id !== $obra->id, 404);
        $parte->delete();

        return redirect()->route('obras.show', [$obra->id, 'pestanas' => 'partes-proveedor'])
            ->with('mensaje', 'Parte de proveedor borrado.');
    }
}
