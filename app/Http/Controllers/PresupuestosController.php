<?php

namespace App\Http\Controllers;

use App\Http\Requests\PresupuestoRequest;
use App\Models\Cliente;
use App\Models\Especialista;
use App\Models\Obra;
use App\Models\Presupuesto;
use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PresupuestosController extends Controller
{
    public function index(): View
    {
        return view('presupuestos.index', ['presupuestos' => Presupuesto::with(['cliente', 'lineas'])->paginate(15)]);
    }

    public function show(int $id): View
    {
        return view('presupuestos.show', ['presupuesto' => Presupuesto::with(['cliente', 'lineas', 'proveedores', 'especialistas', 'incidencias'])->findOrFail($id)]);
    }

    public function create(): View
    {
        return view('presupuestos.create', $this->desplegables());
    }

    public function store(PresupuestoRequest $request): RedirectResponse
    {
        $presupuesto = Presupuesto::create($request->safe()->except(['proveedor_ids', 'especialista_ids']));
        $this->sincronizar($presupuesto, $request);

        return redirect()->route('presupuestos.show', $presupuesto->id)->with('mensaje', 'Presupuesto creado.');
    }

    public function edit(int $id): View
    {
        $presupuesto = Presupuesto::with(['proveedores', 'especialistas'])->findOrFail($id);

        return view('presupuestos.edit', ['presupuesto' => $presupuesto] + $this->desplegables());
    }

    public function update(PresupuestoRequest $request, int $id): RedirectResponse
    {
        $presupuesto = Presupuesto::findOrFail($id);
        $presupuesto->update($request->safe()->except(['proveedor_ids', 'especialista_ids']));
        $this->sincronizar($presupuesto, $request);

        return redirect()->route('presupuestos.show', $presupuesto->id)->with('mensaje', 'Presupuesto actualizado.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Presupuesto::findOrFail($id)->delete();

        return redirect()->route('presupuesto.index')->with('mensaje', 'Presupuesto borrado.');
    }

    /** Las dos relaciones se guardan igual en store y en update */
    private function sincronizar(Presupuesto $presupuesto, PresupuestoRequest $request): void
    {
        $presupuesto->proveedores()->sync($request->validated('proveedor_ids', []));
        $presupuesto->especialistas()->sync($request->validated('especialista_ids', []));
    }

    /** Lo que necesita el formulario en create y edit */
    private function desplegables(): array
    {
        return [
            'clientes' => Cliente::orderBy('apellidos')->get(),
            'obra' => Obra::orderBy('codigo')->get(),
            'proveedores' => Proveedor::orderBy('nombre')->get(),
            'especialistas' => Especialista::orderBy('nombre')->get(),
        ];
    }
}
