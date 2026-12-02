<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Enums\Turno;
use App\Models\User;
use App\Rules\CorreoInstitucional;
use App\Support\Formatos;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Registro del alumno: nombre, correo institucional, contraseña, carrera, código, grado y turno.
 */
class RegistroAlumnoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => Str::lower(trim((string) $this->input('email'))),
            'num_control' => Formatos::digitos($this->input('num_control')),
            'name' => Formatos::limpiar($this->input('name')),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:5', 'max:255', 'regex:'.Formatos::NOMBRE_PERSONA],
            // Solo el correo institucional del alumno (@alumnos.udg.mx): no es opcional
            'email' => ['required', 'string', 'email', 'max:255', CorreoInstitucional::alumno(), Rule::unique(User::class)],
            'password' => ['required', 'confirmed', Password::defaults()],
            'carrera_id' => ['required', 'integer', Rule::exists('carreras', 'id')],
            'num_control' => ['required', 'regex:'.Formatos::CODIGO_ALUMNO, Rule::unique('alumnos', 'num_control')],
            'grado' => ['required', 'integer', 'between:1,12'],
            'turno' => ['required', Rule::enum(Turno::class)],
            'aviso_privacidad' => ['accepted'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'email' => 'correo electrónico',
            'password' => 'contraseña',
            'carrera_id' => 'carrera',
            'num_control' => 'código de alumno',
            'grado' => 'grado',
            'turno' => 'turno',
            'aviso_privacidad' => 'Términos de uso y Aviso de Privacidad',
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => 'Falta :attribute: este campo es obligatorio.',
            'email.email' => 'Escribe un correo válido, por ejemplo nombre@dominio.com.',
            'email.unique' => 'Ya existe una cuenta con ese correo. Inicia sesión o recupera tu contraseña.',
            'num_control.unique' => 'Ya existe una cuenta con ese código de alumno.',
            'carrera_id.exists' => 'Selecciona una carrera válida.',
            'password.confirmed' => 'Las contraseñas no coinciden. Escribe la misma en ambos campos.',
            'aviso_privacidad.accepted' => 'Para registrarte, acepta los Términos de uso y el Aviso de Privacidad Integral de la UdeG.',
            'grado.between' => 'El grado va del 1 al 12.',
            ...Formatos::mensajes(),
        ];
    }
}
