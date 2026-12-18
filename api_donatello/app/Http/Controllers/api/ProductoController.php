<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $producto = Producto::all();
        return response()->json($producto, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'categoria_id' => 'required|integer|exists:categoria,id',
            'nombre' => 'required|string|max:150',
            'unidad' => 'required|string|max:10',
            'perecedero' => 'required|boolean',
            'stock_minimo' => 'required|numeric|min:0'
        ]);

        $producto = Producto::create($datos);

        return response()->json([
            'mensaje' => 'Producto registrado correctamente',
            'producto' => $producto
        ], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $producto = Producto::find($id);
        if($producto == null) {
            return response()->json([
                'mensaje' => 'Producto no encontrado'
            ], 404);

        }

        return response()->json([$producto, 200]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $producto = Producto::find($id);
        if($producto == null) {
            return response()->json([
                'mensaje' => 'Producto no encontrado'
            ], 404);
        }

        $datos = $request->validate([
            'categoria_id' => 'required|integer|exists:categoria,id',
            'nombre' => 'required|string|max:150',
            'unidad' => 'required|string|max:10',
            'perecedero' => 'required|boolean',
            'stock_minimo' => 'required|numeric|min:0'
        ]);

        $producto->update($datos);

        return response()->json([
            'mensaje' => 'Producto modificado correctamente',
            'producto' => $producto
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $producto = Producto::find($id);
        if($producto == null) {
            return response()->json([
                'mensaje' => 'Producto no encontrado'
                            
            ], 404);
        }

        $producto->delete();
        return response()->json([
            'mensaje' => 'Producto eliminado correctamente'
        ], 200);
    }
}
