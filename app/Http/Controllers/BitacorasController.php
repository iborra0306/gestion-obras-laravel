<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArchivoRequest;
use App\Http\Requests\IncidenciaRequest;
use App\Http\Requests\ObeservacionRequest;
use App\Models\Archivo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BitacorasController extends Controller
{
    public function padre(string $tipo, int $id): Model
    {
        return Relation::getMorphedModel($tipo)::findOrFail($id);
    }

    public function observacion(ObeservacionRequest $request, string $tipo, int $id): RedirectResponse
    {
        $this->padre($tipo, $id)->observaciones()->create([
            'texto' => $request->validated('texto'),
            'user_id' => $request->user()->id,
        ]);

        return back()->with('mensaje', 'Observación añadida.');
    }

    public function incidencia(IncidenciaRequest $request, string $tipo, int $id): RedirectResponse
    {
        $this->padre($tipo, $id)->incidencias()->create([
            'texto' => $request->validated('texto'),
            'user_id' => $request->user()->id,
        ]);

        return back()->with('mensaje', 'Incidencia añadida.');
    }

    public function archivo(ArchivoRequest $request, string $tipo, int $id): RedirectResponse
    {
        $fichero = $request->file('archivo');
        $mime = $fichero->getMimeType();

        $this->padre($tipo, $id)->archivos()->create([
            'nombre_archivo' => $fichero->getClientOriginalName(),
            'ruta' => $fichero->store("archivos/{$tipo}"),
            'tipo' => match (true) {
                str_starts_with($mime, 'image/') => 'imagen',
                $mime === 'application/pdf' => 'pdf',
                default => 'otro',
            },
        ]);

        return back()->with('mensaje', 'Archivo subido.');
    }

    public function descargar(int $id): StreamedResponse
    {
        $archivo = Archivo::findOrFail($id);

        return Storage::download($archivo->ruta, $archivo->nombre_archivo);
    }

    public function borrar(int $id): RedirectResponse
    {
        Archivo::findOrFail($id)->delete();

        return back()->with('mensaje', 'Archivo borrado.');
    }
}
