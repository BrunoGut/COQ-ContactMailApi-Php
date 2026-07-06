<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

final class SendContactMailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'mensaje' => ['required', 'string', 'min:1', 'max:3000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio',
            'nombre.string' => 'El nombre debe ser texto',
            'nombre.min' => 'Debe tener al menos 3 caracteres',
            'nombre.max' => 'El nombre no puede superar los 120 caracteres',
            'email.required' => 'El email es obligatorio',
            'email.email' => 'Formato de email inválido',
            'email.max' => 'El email no puede superar los 160 caracteres',
            'mensaje.required' => 'El mensaje es obligatorio',
            'mensaje.string' => 'El mensaje debe ser texto',
            'mensaje.max' => 'El mensaje no puede superar los 3000 caracteres',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Los datos enviados no son válidos',
            'errors' => $validator->errors(),
        ], 422));
    }
}
