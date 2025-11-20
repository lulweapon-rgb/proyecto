<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CategoriaServicio;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = CategoriaServicio::withCount('publicaciones')->paginate(15);
        return view('admin.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.categorias.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias_servicio,nombre',
            'descripcion' => 'nullable|string|max:1000',
            'icono' => 'nullable|string|max:255',
            'activo' => 'boolean',
        ]);

        CategoriaServicio::create($validated);

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría creada exitosamente');
    }

    public function edit($id)
    {
        $categoria = CategoriaServicio::findOrFail($id);
        return view('admin.categorias.edit', compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        $categoria = CategoriaServicio::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias_servicio,nombre,' . $id,
            'descripcion' => 'nullable|string|max:1000',
            'icono' => 'nullable|string|max:255',
            'activo' => 'boolean',
        ]);

        $categoria->update($validated);

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría actualizada exitosamente');
    }

    public function destroy($id)
    {
        $categoria = CategoriaServicio::findOrFail($id);
        $categoria->update(['activo' => false]);

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría desactivada exitosamente');
    }
}