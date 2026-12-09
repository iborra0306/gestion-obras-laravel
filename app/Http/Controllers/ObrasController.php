<?php

namespace App\Http\Controllers;

use App\Http\Requests\ObraRequest;
use App\Http\Requests\VincularPresupuestoRequest;
use App\Models\Cliente;
use App\Models\Obra;
use App\Models\Presupuesto;
use App\Services\ObraService;
use App\Services\ResumenFinanciero;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObrasController extends Controller
{
    public function index(ResumenFinanciero $resumen): View
    {
        $obras = Obra::with('cliente')->orderBy('codigo')->paginate(15);

        $resumenes = $obras->getCollection()
            ->mapWithKeys(fn ($o) => [$o->id => $resumen->obra($o)]);

        return view('obras.index', compact('obras', 'resumenes'));
    }

    public const PESTANAS = [
        'resumen' => 'Resumen',
        'partes-trabajo' => 'Partes de trabajo',
        'partes-proveedor' => 'Proveedores',
        'partes-especialista' => 'Especialistas',
        'ingresos' => 'Ingresos'
    ];

    public function show(Request $request, int $id, ResumenFinanciero $resumen): View
    {
        $obra = Obra::findOrFail($id);
        $pestanas = self::PESTANAS;
        $pestana = in_array($request->query('pestana'), array_keys($pestanas), true) ? $request->query('pestana') : 'resumen';
        // se calcula solo cunado la pestaña es el resumen
        // con collect() la variable existe en otras pestañas
        $libres = $pestana === 'resumen'
            ? Presupuesto::whereNull('obra_id')->where('cliente_id', $obra->cliente_id)->orderBy('codigo')->get()
            : collect();

        $obra->load(match ($pestana) {
            'partes-trabajo' => ['partesTrabajo.lineas.trabajador'],
            'partes-proveedor' => ['partesProveedor.proveedor'],
            'partes-especialista' => ['partesEspecialista.especialista'],
            'ingresos' => ['ingresos'],
            default => ['cliente', 'presupuestos.lineas'],
        });

        // Como las bitacoras se ven en todas las pestañaas asi se cargan siempre
        $obra->load(['observaciones.usuario', 'incidencias.usuario', 'archivos']);

        $r = $resumen->obra($obra);

        return view('obras.show', compact('obra', 'pestanas', 'pestana', 'libres', 'r'));
    }

    public function create(): View
    {
        return view('obras.create', ['clientes' => Cliente::orderBy('apellidos')->get()]);
    }

    public function edit(int $id): View
    {

        return view('obras.edit', ['obra' => Obra::findOrFail($id), 'clientes' => Cliente::orderBy('apellidos')->get()]);
    }

    public function store(ObraRequest $request, ObraService $servicio): RedirectResponse
    {
        $obra = $servicio->crear($request->validated());

        return redirect()->route('obras.show', $obra->id)
            ->with('mensaje', "Obra {$obra->codigo} creada correctamente.");
    }

    public function update(ObraRequest $request, int $id): RedirectResponse
    {
        $obra = Obra::findOrFail($id);
        $obra->update($request->validated());

        return redirect()->route('obras.show', $id)
            ->with('mensaje', "Obra {$obra->codigo} actualizada correctamente.");
    }

    public function destroy(int $id, ObraService $servicio): RedirectResponse
    {
        $obra = Obra::findOrFail($id);

        $servicio->borrar($obra);

        return redirect()->route('obras.index')
            ->with('mensaje', "Obra {$obra->codigo} eliminado correctamente");
    }

    public function vincularPresupuesto(VincularPresupuestoRequest $request, Obra $obra): RedirectResponse
    {
        Presupuesto::findOrFail($request->validated('presupuesto_id'))->update(['obra_id' => $obra->id]);

        return redirect()->route('obras.show', $obra->id)->with('mensaje', 'Presupuesto vinculado.');
    }
}