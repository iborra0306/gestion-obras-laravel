<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GastoRequest extends FormRequest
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
            'direccion_obra' => ['nullable', 'string', 'max:255'],
            'inicio_obra' => ['nullable', 'date'],
            'solicitud_obra' => ['nullable', 'date'],
            'fin_obra' => ['nullable', 'date', 'after_or_equal:inicio_obra'],
            'mandante' => ['boolean'],
            'gestion_licencia' => ['boolean'],
            'pago_icio' => ['boolean'],
            'presupuesto_id' => ['nullable', 'exists:presupuestos,id'],

        ];
    }
}
