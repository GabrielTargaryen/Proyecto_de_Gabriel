<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index()
    {
        return Categoria::withCount('productos')->orderBy('id', 'desc')->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre',
            'descripcion' => 'nullable|string',
            'activo' => 'boolean'
        ]);
        $categoria = Categoria::create($data);
        return response()->json($categoria, Response::HTTP_CREATED);
    }

    public function show($id)
    {
        return response()->json(Categoria::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nombre' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('categorias')->ignore($id)
            ],
            'descripcion' => 'nullable|string',
            'activo' => 'boolean'
        ]);
        $categoria = Categoria::findOrFail($id);
        $categoria->update($data);
        return response()->json($categoria);
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return response()->json(['mensaje'=>'Categoria Eliminada']);
    }
}