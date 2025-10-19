<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProductoController extends Controller
{
    public function index()
    {
        return Producto::with('categoria')->orderBy('id', 'desc')->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'descripcion' => 'nullable|string',
            'nombre' => 'required|string|max:255|unique:productos,nombre',
            'sku' => 'nullable|string|max:100|unique:productos,sku',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'activo' => 'boolean',
        ]);
        $producto = Producto::create($data);
        return response()->json($producto, Response::HTTP_CREATED);
    }

    public function show(Producto $producto)
    {
        return $producto->load('categoria');
    }

    public function update(Request $request, Producto $producto)
    {
        $data = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'descripcion' => 'nullable|string',
            'nombre' => 'required|string|max:255|unique:productos,nombre,' . $producto->id,
            'sku' => 'nullable|string|max:100|unique:productos,sku,' . $producto->id,
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'activo' => 'boolean',
        ]);
        $producto->update($data);
        return response()->json($producto);
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}