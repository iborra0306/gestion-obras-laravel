<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FaltaRequest extends FormRequest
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
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'tipo' => ['nullable', 'in:vacaciones,baja_medica,personal,injustificada,otro'],
            'motivo' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'fecha_inicio' => 'fecha inicio',
            'fecha_fin' => 'fecha fin',
            'nif' => 'nif',
            'tipo' => 'tipo',
            'motivo' => 'motivo',
        ];
    }
}
