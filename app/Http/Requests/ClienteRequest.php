<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ReglasParciales;
use Illuminate\Validation\Rule;

class ClienteRequest extends GestionRequest
{
    use ReglasParciales;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->parcial([
            'nombre' => ['required', 'string', 'max:255'],
            'apellidos' => ['nullable', 'string', 'max:255'],
            'nif' => ['nullable', 'string', 'max:20', Rule::unique('clientes', 'nif')->ignore($this->route('cliente')  ?? $this->route('id'))],
            'direccion' => ['required', 'string', 'max:255'],
            'cod_postal' => ['nullable', 'string', 'max:10'],
            'telefono' => ['required', 'string', 'max:20'],
        ]);
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'apellidos' => 'apellidos',
            'nif' => 'nif',
            'direccion' => 'dirección',
            'telefono' => 'teléfono',
            'cod_postal' => 'código postal',
        ];
    }
}
