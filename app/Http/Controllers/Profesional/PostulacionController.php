<?php

namespace App\Http\Controllers\Profesional;

use App\Http\Controllers\Controller;
use App\Models\Postulacion;
use App\Models\Publicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostulacionController extends Controller
{
    public function index()
    {
        $postulaciones = Postulacion::with(['publicacion.categoriaServicio', 'publicacion.cliente'])
            ->where('profesional_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('profesional.postulaciones.index', compact('postulaciones'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'publicacion_id' => 'required|exists:publicaciones,id',
            'mensaje' => 'required|string|max:1000',
            'precio_propuesto' => 'required|numeric|min:0|max:999999.99',
            'dias_estimados' => 'required|integer|min:1|max:365',
        ], [
            'publicacion_id.required' => 'La publicación es requerida',
            'mensaje.required' => 'El mensaje es obligatorio',
            'mensaje.max' => 'El mensaje no puede exceder 1000 caracteres',
            'precio_propuesto.required' => 'El precio propuesto es obligatorio',
            'precio_propuesto.numeric' => 'El precio debe ser un número válido',
            'dias_estimados.required' => 'Los días estimados son obligatorios',
            'dias_estimados.min' => 'Debe ser al menos 1 día',
        ]);

        // Verificar que la publicación esté disponible
        $publicacion = Publicacion::findOrFail($validated['publicacion_id']);
        
        if ($publicacion->estado !== 'publicada') {
            return back()->withErrors(['error' => 'Esta publicación ya no está disponible']);
        }

        // Verificar que no haya postulado antes
        $yaPostulo = Postulacion::where('publicacion_id', $validated['publicacion_id'])
            ->where('profesional_id', auth()->id())
            ->exists();

        if ($yaPostulo) {
            return back()->withErrors(['error' => 'Ya has postulado a esta publicación']);
        }

        DB::beginTransaction();

        try {
            // Crear postulación
            Postulacion::create([
                'publicacion_id' => $validated['publicacion_id'],
                'profesional_id' => auth()->id(),
                'mensaje' => $validated['mensaje'],
                'precio_propuesto' => $validated['precio_propuesto'],
                'dias_estimados' => $validated['dias_estimados'],
                'estado' => 'pendiente',
            ]);

            // Actualizar contador de postulaciones
            $publicacion->increment('postulaciones_count');

            // Si es la primera postulación, cambiar estado
            if ($publicacion->postulaciones_count == 1) {
                $publicacion->update(['estado' => 'postulaciones']);
            }

            DB::commit();

            return redirect()->route('profesional.postulaciones.index')
                ->with('success', '¡Postulación enviada exitosamente!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al enviar la postulación'])->withInput();
        }
    }

    public function destroy($id)
    {
        $postulacion = Postulacion::where('id', $id)
            ->where('profesional_id', auth()->id())
            ->where('estado', 'pendiente')
            ->firstOrFail();

        DB::beginTransaction();

        try {
            $publicacion = $postulacion->publicacion;
            $postulacion->update(['estado' => 'cancelada']);
            
            $publicacion->decrement('postulaciones_count');

            DB::commit();

            return back()->with('success', 'Postulación cancelada');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al cancelar la postulación']);
        }
    }
}
