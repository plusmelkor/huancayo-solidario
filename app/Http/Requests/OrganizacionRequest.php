<?php

namespace App\Http\Requests;

use App\Models\Organizacion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación de los datos públicos de la organización.
 */
class OrganizacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esOrganizacion() ?? false;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'tipo' => ['required', Rule::in(array_keys(Organizacion::TIPOS))],
            'ruc' => ['nullable', 'digits:11'],
            'descripcion' => ['required', 'string', 'max:2000'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'distrito_id' => ['nullable', 'exists:distritos,id'],
            'telefono' => ['nullable', 'regex:/^\d{6,9}$/'],
            'email_contacto' => ['nullable', 'email', 'max:150'],
        ];
    }

    public function attributes(): array
    {
        return [
            'descripcion' => 'descripción',
            'direccion' => 'dirección',
            'distrito_id' => 'distrito',
            'telefono' => 'teléfono',
            'email_contacto' => 'correo de contacto',
        ];
    }
}
