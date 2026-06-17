<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AccionesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tipo_accion' => 'required',
            'fecha_hora' => 'required',
            'estado_accion' => 'required',
            'id_esp32' => 'required|exists:esp32,id_esp32'
        ];
    }

    public function messages(): array
    {
        return [
            'tipo_accion.required' => 'El tipo de acción es obligatorio',
            'fecha_hora.required' => 'La fecha y hora son obligatorias',
            'estado_accion.required' => 'El estado es obligatorio',
            'id_esp32.required' => 'El ESP32 es obligatorio',
            'id_esp32.exists' => 'El ESP32 no existe'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'ok' => false,
                'mensaje' => 'Errores de validación',
                'errores' => $validator->errors()
            ], 422)
        );
    }
}