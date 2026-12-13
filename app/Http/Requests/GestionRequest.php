<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/** Base de los Request que comparten la web y la API. */
abstract class GestionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /** En la web y al crear, obligatorio. Al modificar desde la API, solo si se envía. */
    protected function obligatorio(): array
    {
        return $this->esApi() && ! $this->isMethod('POST') ? ['sometimes', 'required'] : ['required'];
    }

    protected function esApi(): bool
    {
        return $this->is('api/*');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}
