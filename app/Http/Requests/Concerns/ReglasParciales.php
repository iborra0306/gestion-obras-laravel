<?php

namespace App\Http\Requests\Concerns;

trait ReglasParciales
{
    protected function parcial(array $reglas): array
    {
        // Web y POST de la API
        if (! $this->is('api/*') || $this->isMethod('POST')) {
            return $reglas;
        }

        // PUT/PATCH de la API: required pasa a sometimes
        return array_map(function ($regla) {
            $regla = is_string($regla) ? explode('|', $regla) : $regla;

            return array_map(fn ($r) => $r === 'required' ? 'sometimes' : $r, $regla);
        }, $reglas);
    }
}
