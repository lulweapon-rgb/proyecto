<?php

namespace App\Http\Controllers\Profesional;

use App\Http\Controllers\Controller;
use App\Models\Publicacion;
use Illuminate\Http\Request;

class TrabajoController extends Controller
{
    public function index(Request $request)
    {
        $query = Publicacion::with(['cliente', 'categoriaServicio'])
            ->where('profesional_asignado_id', auth()->id());

        // Filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $trabajos = $query->latest()->paginate(10);

        return view('profesional.trabajos.index', compact('trabajos'));
    }

    public function show($id)
    {
        $trabajo = Publicacion::with(['cliente', 'categoriaServicio'])
            ->where('profesional_asignado_id', auth()->id())
            ->findOrFail($id);

        return view('profesional.trabajos.show', compact('trabajo'));
    }

    public function iniciar($id)
    {
        $trabajo = Publicacion::where('id', $id)
            ->where('profesional_asignado_id', auth()->id())
            ->where('estado', 'asignada')
            ->firstOrFail();

        $trabajo->update([
            'estado' => 'en_proceso',
            'fecha_inicio' => now(),
        ]);

        return redirect()->route('profesional.trabajos.show', $id)
            ->with('success', 'Trabajo iniciado exitosamente');
    }

    public function finalizar(Request $request, $id)
    {
        $validated = $request->validate([
            'presupuesto_final' => 'required|numeric|min:0',
            'notas_finalizacion' => 'nullable|string|max:500',
        ]);

        $trabajo = Publicacion::where('id', $id)
            ->where('profesional_asignado_id', auth()->id())
            ->where('estado', 'en_proceso')
            ->firstOrFail();

        $trabajo->update([
            'estado' => 'finalizada',
            'fecha_finalizacion' => now(),
            'presupuesto_final' => $validated['presupuesto_final'],
            'notas_internas' => $validated['notas_finalizacion'] ?? null,
        ]);

        // Actualizar contador del profesional
        if (auth()->user()->profesional) {
            auth()->user()->profesional->increment('trabajos_completados');
        }

        return redirect()->route('profesional.trabajos.show', $id)
            ->with('success', 'Trabajo finalizado exitosamente');
    }
}
