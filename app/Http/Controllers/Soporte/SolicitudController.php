<?php

namespace App\Http\Controllers\Soporte;

use App\Http\Controllers\Controller;
use App\Models\Publicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SolicitudController extends Controller
{
    public function index(Request $request)
    {
        $query = Publicacion::with(['cliente', 'categoriaServicio', 'profesionalAsignado']);

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Filtro por código
        if ($request->filled('codigo_solicitud')) {
            $query->where('codigo_solicitud', 'LIKE', '%' . $request->codigo_solicitud . '%');
        }

        $solicitudes = $query->latest()->paginate(15);

        return view('soporte.solicitudes.index', compact('solicitudes'));
    }

    public function show($id)
    {
        $solicitud = Publicacion::with(['cliente', 'categoriaServicio', 'profesionalAsignado', 'postulaciones.profesional'])
            ->findOrFail($id);

        return view('soporte.solicitudes.show', compact('solicitud'));
    }

    public function destroy(Request $request, $id)
    {
        $request->validate([
            'motivo' => 'required|string|max:500',
        ], [
            'motivo.required' => 'Debes proporcionar un motivo para eliminar la solicitud',
        ]);

        DB::beginTransaction();

        try {
            $solicitud = Publicacion::findOrFail($id);
            
            // Guardar motivo antes de eliminar
            $solicitud->update([
                'estado' => 'cancelada',
                'notas_internas' => 'ELIMINADA POR SOPORTE: ' . $request->motivo,
            ]);

            // Soft delete
            $solicitud->delete();

            DB::commit();

            return redirect()->route('soporte.solicitudes.index')
                ->with('success', 'Solicitud eliminada exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al eliminar la solicitud']);
        }
    }

    public function cambiarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:publicada,cancelada,rechazada',
            'notas' => 'nullable|string|max:500',
        ]);

        $solicitud = Publicacion::findOrFail($id);
        
        $solicitud->update([
            'estado' => $request->estado,
            'notas_internas' => $request->notas ?? $solicitud->notas_internas,
        ]);

        return back()->with('success', 'Estado actualizado exitosamente');
    }
}
