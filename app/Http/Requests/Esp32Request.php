<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class Esp32Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_dispositivo' => 'required',
            'direccion_ip' => 'required',
            'estado' => 'required',
            'id_usuario' => 'required|exists:usuario,id_usuario'
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_dispositivo.required' => 'El nombre del dispositivo es obligatorio',
            'direccion_ip.required' => 'La IP es obligatoria',
            'estado.required' => 'El estado es obligatorio',
            'id_usuario.required' => 'El usuario es obligatorio',
            'id_usuario.exists' => 'El usuario no existe'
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