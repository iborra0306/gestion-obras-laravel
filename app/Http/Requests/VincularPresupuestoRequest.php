<?php

namespace App\Http\Requests;

use App\Models\Presupuesto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class VincularPresupuestoRequest extends FormRequest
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
            'presupuesto_id' => ['required', 'exists:presupuestos,id']
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $v) {
                $obra = $this->route('obra');
                $presupuesto = Presupuesto::find($this->input('presupuesto_id'));
                
                if ($presupuesto && ($presupuesto->obra_id !== null || $presupuesto->cliente_id !== $obra->cliente_id)) {
                    $v->errors()->add('presupuesto_id', 'El presupuesto no está libre o no es del cliente del envío.');
                }
            }
        ];
    }
}
