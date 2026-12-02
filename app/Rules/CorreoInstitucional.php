<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

/**
 * El correo debe ser de uno de los dominios institucionales indicados (coincidencia exacta del dominio).
 *
 *  - Alumnos: config('practicas.google.dominios_alumno')   → @alumnos.udg.mx
 *  - Personal: config('practicas.google.dominios_personal') → @academicos.udg.mx, @csh.udg.mx, @udg.mx
 *
 * Los dominios se configuran en el .env (GOOGLE_DOMINIOS_ALUMNO / GOOGLE_DOMINIOS_PERSONAL).
 */
class CorreoInstitucional implements ValidationRule
{
    /** @param  list<string>  $dominios */
    public function __construct(private readonly array $dominios) {}

    public static function alumno(): self
    {
        return new self(array_values(config('practicas.google.dominios_alumno')));
    }

    public static function personal(): self
    {
        return new self(array_values(config('practicas.google.dominios_personal')));
    }

    /** «@alumnos.udg.mx» o «@academicos.udg.mx, @csh.udg.mx o @udg.mx», para mensajes y textos de ayuda. */
    public function lista(): string
    {
        return collect($this->dominios)->map(fn (string $d) => '@'.$d)->join(', ', ' o ');
    }

    /** Patrón para el atributo pattern del <input> (validación inmediata en el navegador). */
    public function patronHtml(): string
    {
        // Solo se escapa el punto: fuera de [] el guion ya es literal (y «\-» es inválido con la bandera v del navegador)
        $dominios = collect($this->dominios)->map(fn (string $d) => str_replace('.', '\.', $d))->join('|');

        return '[^@\s]+@('.$dominios.')';
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $dominio = Str::lower(Str::afterLast((string) $value, '@'));

        if (! in_array($dominio, array_map(Str::lower(...), $this->dominios), true)) {
            $fail('Usa tu correo institucional: '.$this->lista().'.');
        }
    }
}
