<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuario;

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
        $usuario = Usuario::create([
            'nombre' => $request->input('nombre'),
            'apellidos' => $request->input('apellidos'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'telefono' => $request->input('telefono'),
            'rol' => $request->input('rol'),
            'entidad_id' => $request->input('entidad_id')
        ]);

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
        if($usuario == null) {
            return response()->json([
                'mensaje' => 'Usuario no encontrado'
            ], 404);
        }

        $usuario->update([
            'nombre' => $request->input('nombre'),
            'apellidos' => $request->input('apellidos'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'telefono' => $request->input('telefono'),
            'rol' => $request->input('rol'),
            'entidad_id' => $request->input('entidad_id')
        ]);

        return response()->json([
            'mensaje' => 'Usuario registrado correctamente',
            'usuario' => $usuario
        ], 201);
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
