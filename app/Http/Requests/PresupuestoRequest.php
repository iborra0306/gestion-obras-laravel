<?php

namespace App\Http\Requests;

use App\Models\Obra;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class PresupuestoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'obra_id' => ['nullable', 'exists:obras,id'],
            'fecha' => ['nullable', 'date'],
            'iva' => ['nullable', 'numeric', 'between:0,100'],
            'estado' => ['nullable', 'in:aprobado,no_aprobado'],
            'nombre_cliente' => ['nullable', 'string', 'max:255'],
            'nif' => ['nullable', 'string', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:255'],
            'proveedor_ids' => ['sometimes', 'array'],
            'proveedor_ids.*' => ['exists:proveedores,id',],
            'especialista_ids' => ['sometimes', 'array'],
            'especialista_ids.*' => ['exists:especialistas,id'],
        ];
    }

    /** Cómo se llama cada campo en los mensajes que no personalizamos. */
    public function attributes(): array
    {
        return [
            'cliente_id' => 'cliente',
            'obra_id' => 'obra',
            'fecha' => 'fecha',
            'iva' => 'iva',
            'estado' => 'estado',
            'nombre_cliente' => 'nombre cliente',
            'nif' => 'nif',
            'direccion' => 'direccion',
            'telefono' => 'telefono',
            'proveedor_ids' => 'proveedores',
            'especialista_ids' => 'especialistas',
        ];
    }

    /** Regla que depende de otra tabla: si el presuouesto tiene obra y la obra tiene cliente, deben coincidir. */
    public function after(): array
    {
        return [
            function (Validator $v) {
                $obra = Obra::find($this->input('obra_id'));

                if ($obra?->cliente_id && $obra->cliente_id != $this->input('cliente_id')) {
                    $v->errors()->add('cliente_id', 'El cliente no es el de la obra.');
                }
            },
        ];
    }
}
