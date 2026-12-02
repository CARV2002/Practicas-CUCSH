<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Rol;
use App\Models\User;
use App\Rules\CorreoInstitucional;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Datos de la cuenta en «Mi perfil»: nombre y correo (único).
 * Al cambiar el correo se conserva la misma regla que al crear la cuenta: el alumno solo con su correo
 * institucional de alumno y el personal solo con un dominio institucional; la empresa, con cualquiera.
 */
class ProfileUpdateRequest extends FormRequest
{
    /**
     * Reglas de validación.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                ...$this->reglaDeDominio(),
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
        ];
    }

    /** @return list<CorreoInstitucional> */
    private function reglaDeDominio(): array
    {
        $user = $this->user();

        return match (true) {
            $user->hasRole(Rol::Alumno->value) => [CorreoInstitucional::alumno()],
            $user->hasAnyRole([Rol::Administrador->value, Rol::Vinculacion->value, Rol::Coordinador->value]) => [CorreoInstitucional::personal()],
            default => [],
        };
    }
}
