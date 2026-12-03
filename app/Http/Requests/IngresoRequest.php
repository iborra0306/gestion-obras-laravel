<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class IngresoRequest extends FormRequest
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
            'importe' => ['required', 'numeric', 'gt:0'],
            'tipo' => ['nullable', 'string', 'max:255'],
            'documento' => ['nullable', 'string', 'max:255'],
            'num_documento' => ['nullable', 'string', 'max:255'],
            'fecha' => ['nullable', 'date'],
            'cliente_id' => ['nullable', 'exists:clientes,id'],
        ];
    }

    /** El cliente del cobro, si viene, debe ser el del envío. */
    public function after(): array
    {
        return [
            function (Validator $v) {
                $obra = $this->route('obra');   // modelo: la ruta usa {obra} y el controlador tipa Obra $obra

                if ($this->filled('cliente_id') && $obra->cliente_id != $this->input('cliente_id')) {
                    $v->errors()->add('cliente_id', 'El cliente no es el del envío.');
                }
            },
        ];
    }
}
