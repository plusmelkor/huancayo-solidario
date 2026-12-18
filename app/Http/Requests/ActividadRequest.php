<?php

namespace App\Http\Requests;

use App\Models\Actividad;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validación al crear o editar una actividad.
 */
class ActividadRequest extends FormRequest
{
    public function authorize(): bool
    {
        // El permiso sobre la actividad concreta se revisa en el controlador con la política.
        return $this->user()?->esOrganizacion() ?? false;
    }

    public function rules(): array
    {
        $creando = $this->isMethod('post');

        return [
            'area_id' => ['required', 'exists:areas,id'],
            'distrito_id' => ['required', 'exists:distritos,id'],
            'titulo' => ['required', 'string', 'min:5', 'max:150'],
            'descripcion' => ['required', 'string', 'min:20', 'max:3000'],
            'requisitos' => ['nullable', 'string', 'max:500'],
            'lugar' => ['required', 'string', 'max:200'],
            // Al crear, la actividad debe ser a futuro; al editar se permite corregir una en curso
            'fecha_inicio' => $creando ? ['required', 'date', 'after:now'] : ['required', 'date'],
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio'],
            'vacantes' => ['required', 'integer', 'min:1', 'max:500'],
            'horas_estimadas' => ['required', 'integer', 'min:1', 'max:200'],
            'estado' => ['required', Rule::in($creando
                ? [Actividad::BORRADOR, Actividad::PUBLICADA]
                : array_keys(Actividad::ESTADOS))],
        ];
    }

    /** Una organización sin verificar puede preparar borradores, pero no publicar. */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $organizacion = $this->user()->organizacion;
                if ($this->input('estado') === Actividad::PUBLICADA && ! $organizacion?->verificada) {
                    $validator->errors()->add(
                        'estado',
                        'Tu organización aún no ha sido verificada. Guarda la actividad como borrador; podrás publicarla cuando el administrador la verifique.'
                    );
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'area_id' => 'área',
            'distrito_id' => 'distrito',
            'titulo' => 'título',
            'descripcion' => 'descripción',
            'fecha_inicio' => 'fecha y hora de inicio',
            'fecha_fin' => 'fecha y hora de fin',
            'horas_estimadas' => 'horas estimadas',
        ];
    }
}
