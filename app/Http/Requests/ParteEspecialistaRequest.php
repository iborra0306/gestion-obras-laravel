<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ParteEspecialistaRequest extends FormRequest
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
            'especialista_id' => ['required', 'exists:especialistas,id'],
            'importe' => ['required', 'numeric', 'gt::0'],
            'estado_pago' => ['nullable', 'in:pendiente,pagado'],
            'fecha' => ['nullable', 'date'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'documento' => ['nullable', 'string', 'max:255'],
        ];
    }
}
