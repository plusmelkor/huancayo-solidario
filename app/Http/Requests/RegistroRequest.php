<?php

namespace App\Http\Requests;

use App\Models\Organizacion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Validación del registro. Los campos de organización solo se exigen
 * cuando el tipo de cuenta es "organizacion".
 */
class RegistroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $esOrganizacion = $this->input('tipo_cuenta') === 'organizacion';

        return [
            'tipo_cuenta' => ['required', Rule::in(['voluntario', 'organizacion'])],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'telefono' => ['nullable', 'regex:/^9\d{8}$/'],
            'distrito_id' => ['nullable', 'exists:distritos,id'],
            'acepta_privacidad' => ['accepted'],
            'declara_mayoria' => ['accepted'],

            'org_nombre' => [Rule::requiredIf($esOrganizacion), 'nullable', 'string', 'max:150'],
            'org_tipo' => [Rule::requiredIf($esOrganizacion), 'nullable', Rule::in(array_keys(Organizacion::TIPOS))],
            'org_ruc' => ['nullable', 'digits:11'],
            'org_descripcion' => [Rule::requiredIf($esOrganizacion), 'nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nombre completo',
            'telefono' => 'celular',
            'distrito_id' => 'distrito',
            'acepta_privacidad' => 'aceptación de la política de privacidad',
            'declara_mayoria' => 'declaración de mayoría de edad',
            'org_nombre' => 'nombre de la organización',
            'org_tipo' => 'tipo de organización',
            'org_ruc' => 'RUC',
            'org_descripcion' => 'descripción de la organización',
        ];
    }

    public function messages(): array
    {
        return [
            'telefono.regex' => 'El celular debe tener 9 dígitos y empezar con 9.',
        ];
    }
}
