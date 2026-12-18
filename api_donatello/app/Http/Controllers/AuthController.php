<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Iniciar sesión
    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credenciales)) {

            // Regeneramos la sesión por seguridad
            $request->session()->regenerate();

            return response()->json([
                'mensaje' => 'Login correcto',
                'usuario' => Auth::user()
            ], 200);
        }

        return response()->json([
            'mensaje' => 'Email o contraseña incorrectos'
        ], 401);
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'mensaje' => 'Sesión cerrada correctamente'
        ], 200);
    }
}
