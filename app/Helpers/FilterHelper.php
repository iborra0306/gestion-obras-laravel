<?php

namespace App\Helpers;

use Illuminate\Http\Request;

class FilterHelper
{
    public static function applyFilter($query, Request $request, array $buscables, array $filtros = [])
    {
        foreach ($filtros as $filtro) {
            if ($request->filled($filtro)) {
                $query->where($filtro, $request->input($filtro));
            }
        }

        if ($request->filled('search')) {
            foreach (preg_split('/\s+/', trim($request->search)) as $palabra) {
                $query->where(function ($q) use ($buscables, $palabra) {
                    foreach ($buscables as $campo) {
                        $q->orWhere($campo, 'like', "%{$palabra}%");
                    }
                });
            }
        }

        $permitidos = array_merge(['id', 'codigo', 'created_at'], $query->getModel()->getFillable());
        $sort = in_array($request->sort, $permitidos) ? $request->sort : 'id';

        return $query->orderBy($sort, $request->order === 'desc' ? 'desc' : 'asc')
            ->paginate($request->integer('per_page', 15))
            ->withQueryString();
    }
}
