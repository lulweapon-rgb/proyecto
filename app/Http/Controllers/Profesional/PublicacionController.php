<?php

namespace App\Http\Controllers\Profesional;

use App\Http\Controllers\Controller;
use App\Models\Publicacion;
use App\Models\Postulacion;
use Illuminate\Http\Request;

class PublicacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Publicacion::with(['cliente', 'categoriaServicio'])
            ->where('estado', 'publicada')
            ->whereDoesntHave('postulaciones', function($q) {
                $q->where('profesional_id', auth()->id());
            })
            ->latest();

        // Filtro por categoría
        if ($request->filled('categoria')) {
            $query->where('categoria_servicio_id', $request->categoria);
        }

        // Filtro por ciudad
        if ($request->filled('ciudad')) {
            $query->whereHas('cliente', function($q) use ($request) {
                $q->where('ciudad', $request->ciudad);
            });
        }

        $publicaciones = $query->paginate(12);
        
        return view('profesional.publicaciones.index', compact('publicaciones'));
    }

    public function show($id)
    {
        $publicacion = Publicacion::with(['cliente', 'categoriaServicio', 'postulaciones'])
            ->where('estado', 'publicada')
            ->findOrFail($id);

        // Verificar si ya postuló
        $yaPostulo = Postulacion::where('publicacion_id', $id)
            ->where('profesional_id', auth()->id())
            ->exists();

        return view('profesional.publicaciones.show', compact('publicacion', 'yaPostulo'));
    }
}
