<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ParteTrabajoRequest extends FormRequest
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
            'fecha' => ['nullable', 'date'],
            'descripcion' => ['required', 'string'],
            'lineas' => ['sometimes', 'array'],
            'lineas.*.trabajador_id' => ['required', 'exists:trabajadores,id'],
            'lineas.*.horas' => ['required', 'numeric', 'between:0,24'],
            'lineas.*.coste_hora' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /** El formulario ofrece cuatro filas; las que llegan vacías se quitan ANTES de validar. */
    protected function prepareForValidation(): void
    {
        if (is_array($this->input('lineas'))) {
            $this->merge([
                'lineas' => collect($this->input('lineas'))
                    ->reject(fn ($l) => is_array($l) && blank($l['repartidor_id'] ?? null) && blank($l['horas'] ?? null))
                    ->values()->all(),
            ]);
        }
    }
}
