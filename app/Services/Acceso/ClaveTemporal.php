<?php

namespace App\Services\Acceso;

use App\Models\User;
use Illuminate\Support\Str;

class ClaveTemporal
{
    private const LETRAS = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    public function asignar(User $usuario): string
    {
        $clave = $usuario->estudiante?->codigo ?? $this->generar();

        $usuario->forceFill([
            'password' => $clave,
            'debe_cambiar_clave' => true,
            'remember_token' => Str::random(60),
        ])->save();

        return $clave;
    }

    private function generar(): string
    {
        $clave = '';

        for ($i = 0; $i < 10; $i++) {
            $clave .= self::LETRAS[random_int(0, strlen(self::LETRAS) - 1)];
        }

        return $clave;
    }
}
