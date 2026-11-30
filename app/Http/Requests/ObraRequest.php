<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ObraRequest extends FormRequest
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
            'descripcion' => ['required', 'string', 'max:255'],
            'cliente_id' => ['required', 'exists:clientes,id'],
        ];
    }

    /** Mensajes propios, por campo y regla. */
    public function messages(): array
    {
        return [
            'descripcion.required' => 'La descripcion de la obra es obligatorio.',
            'cliente_id.required' => 'El cliente de la obra es obligatorio.',
            'cliente_id.exists' => 'El cliente elegido no existe.'
        ];
    }

    /** Cómo se llama cada campo en los mensajes que no personalizamos. */
    public function attributes(): array
    {
        return [
            'descripcion' => 'descripcion',
            'cliente_id' => 'cliente',
        ];
    }
}
