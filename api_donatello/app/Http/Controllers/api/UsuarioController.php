<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Validation\Rule;


class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarios = Usuario::all();
        return response()->json($usuarios, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'apellidos' => 'required|string|max:150',
            'email' => 'required|email|unique:Usuario,email',
            'password' => 'required|string|min:8',
            'telefono' => 'nullable|string|max:20',
            'rol' => 'required|in:coordinacion,voluntariado,entidad',
            'entidad_id' => 'nullable|exists:Entidad,id'
        ]);

        $usuario = Usuario::create($datos);

        return response()->json([
            'mensaje' => 'Usuario registrado correctamente',
            'usuario' => $usuario
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $usuario = Usuario::find($id);
        if ($usuario == null) {
            return response()->json([
                'mensaje' => 'Usuario no encontrado'
            ], 404);
        }
        return response()->json($usuario, 200);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $usuario = Usuario::find($id);

        if ($usuario == null) {
            return response()->json([
                'mensaje' => 'Usuario no encontrado'
            ], 404);
        }

        $datos = $request->validate([
            'nombre' => 'sometimes|required|string|max:150',
            'apellidos' => 'sometimes|required|string|max:150',
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('Usuario', 'email')->ignore($usuario->id)
            ],
            'password' => 'sometimes|required|string|min:8',
            'telefono' => 'sometimes|nullable|string|max:20',
            'rol' => 'sometimes|required|in:coordinacion,voluntariado',
            'entidad_id' => 'sometimes|nullable|exists:Entidad,id'
        ]);

        $usuario->update($datos);

        return response()->json([
            'mensaje' => 'Usuario actualizado correctamente',
            'usuario' => $usuario
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $usuario = Usuario::find($id);
        if ($usuario == null) {
            return response()->json([
                'mensaje' => 'Usuario no encontrado'
            ], 404);
        }
        $usuario->delete();
        return response()->json([
            'mensaje' => 'Usuario eliminado correctamente'
        ], 200);

    }
}
