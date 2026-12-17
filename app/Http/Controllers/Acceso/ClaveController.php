<?php

namespace App\Http\Controllers\Acceso;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ClaveController extends Controller
{
    public function editar(Request $request): View
    {
        return view('acceso.clave', ['obligatorio' => $request->user()->debe_cambiar_clave]);
    }

    public function actualizar(Request $request): RedirectResponse
    {
        $usuario = $request->user();
        $obligatorio = $usuario->debe_cambiar_clave;

        $datos = $request->validate([
            'clave_actual' => $obligatorio ? ['nullable'] : ['required', 'current_password'],
            'clave' => ['required', 'confirmed', Password::min(8)],
        ], [
            'clave_actual.required' => 'Escribe tu contraseña actual.',
            'clave_actual.current_password' => 'La contraseña actual no es correcta.',
            'clave.required' => 'Escribe la nueva contraseña.',
            'clave.confirmed' => 'Las dos contraseñas no coinciden.',
            'clave.min' => 'La contraseña debe tener al menos :min caracteres.',
        ]);

        $codigo = $usuario->estudiante?->codigo;

        if (($codigo && $datos['clave'] === $codigo) || Hash::check($datos['clave'], $usuario->password)) {
            throw ValidationException::withMessages([
                'clave' => $codigo ? 'La nueva contraseña debe ser distinta a tu código y a la contraseña actual.' : 'La nueva contraseña debe ser distinta a la actual.',
            ]);
        }

        $usuario->forceFill([
            'password' => $datos['clave'],
            'debe_cambiar_clave' => false,
        ])->save();

        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('exito', 'Tu contraseña se guardó. Úsala la próxima vez que inicies sesión.');
    }
}
