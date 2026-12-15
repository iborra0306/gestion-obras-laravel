<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
  * Adapta las peticiones y las respuestas de la API al dataProvider json-server de React-Admin.
  * Solo actúa si la petición lleva la cabecera X-Cliente: react-admin; el resto de clientes
  * (Swagger, los tests, una app móvil) reciben la API tal cual: data, links y meta.
*/
class ReactAdminResponse
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->header('X-Cliente') !== 'react-admin') {
            return $next($request);
        }

         // Antes: los parámetros de React-Admin pasan a ser los de la API.
        if ($request->filled('_start')) {
            $porPagina = max(1, (int) $request->input('_end', 10) - (int) $request->input('_start'));
            $request->merge(['per_page' => $porPagina, 'page' => intdiv((int) $request->input('_start'), $porPagina) + 1]);
        }
        if ($request->filled('_sort')) {
            $request->merge(['sort' => $request->input('_sort'), 'order' => strtolower($request->input('_order', 'asc'))]);
        }
        if ($request->filled('q')) {
            $request->merge(['search' => $request->input('q')]);
        }

        $response = $next($request);

         // Después: sin data/links/meta, con el total en X-Total-Count y un mensaje por campo.
        if ($response instanceof JsonResponse) {
            $datos = $response->getData(true);
            if (is_array($datos) && array_key_exists('data', $datos)) {
                if (isset($datos['meta']['total'])) {
                    $response->headers->set('X-Total-Count', (string) $datos['meta']['total']);
                }
                $response->setData($datos['data']);
            } elseif ($response->getStatusCode() === 422 && isset($datos['errors'])) {
                $response->setData(['message' => $datos['message'] ?? '', 'errors' => array_map(fn ($m) => is_array($m) ? $m[0] : $m, $datos['errors'])]);
            }
        }

        return $response;
    }
}
