<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Publicacion;
use App\Models\Postulacion;
use App\Models\CategoriaServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SolicitudController extends Controller
{
    public function index()
    {
        $solicitudes = Publicacion::where('cliente_id', auth()->id())
            ->with('categoriaServicio')
            ->latest()
            ->paginate(10);
            
        return view('cliente.solicitudes.index', compact('solicitudes'));
    }

    public function create()
    {
        $categorias = CategoriaServicio::where('activo', true)->orderBy('nombre')->get();
        return view('cliente.solicitudes.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'categoria_servicio_id' => 'required|exists:categorias_servicio,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:2000',
            'direccion' => 'required|string|max:500',
            'referencia' => 'nullable|string|max:255',
            'fecha_requerida' => 'required|date|after_or_equal:today',
            'hora_preferida' => 'nullable|date_format:H:i',
            'presupuesto_estimado' => 'nullable|numeric|min:0|max:999999.99',
        ], [
            'categoria_servicio_id.required' => 'Debe seleccionar una categoría',
            'categoria_servicio_id.exists' => 'La categoría seleccionada no es válida',
            'titulo.required' => 'El título es obligatorio',
            'titulo.max' => 'El título no puede exceder 255 caracteres',
            'descripcion.required' => 'La descripción es obligatoria',
            'descripcion.max' => 'La descripción no puede exceder 2000 caracteres',
            'direccion.required' => 'La dirección es obligatoria',
            'fecha_requerida.required' => 'La fecha requerida es obligatoria',
            'fecha_requerida.after_or_equal' => 'La fecha debe ser hoy o posterior',
            'presupuesto_estimado.numeric' => 'El presupuesto debe ser un número válido',
            'presupuesto_estimado.max' => 'El presupuesto no puede exceder 999,999.99',
        ]);

        DB::beginTransaction();

        try {
            // Generar código único de solicitud
            $year = date('Y');
            $lastCode = Publicacion::whereYear('created_at', $year)
                ->orderBy('id', 'desc')
                ->first();
            
            $nextNumber = $lastCode ? intval(substr($lastCode->codigo_solicitud, -4)) + 1 : 1;
            $codigoSolicitud = 'SOL-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            // Crear la publicación
            $publicacion = Publicacion::create([
                'codigo_solicitud' => $codigoSolicitud,
                'cliente_id' => auth()->id(),
                'categoria_servicio_id' => $validated['categoria_servicio_id'],
                'titulo' => $validated['titulo'],
                'descripcion' => $validated['descripcion'],
                'direccion' => $validated['direccion'],
                'referencia' => $validated['referencia'] ?? null,
                'fecha_requerida' => $validated['fecha_requerida'],
                'hora_preferida' => $validated['hora_preferida'] ?? null,
                'presupuesto_estimado' => $validated['presupuesto_estimado'] ?? null,
                'estado' => 'publicada', 
                'prioridad' => 1,
            ]);

            // Actualizar contador de solicitudes del cliente
            if (auth()->user()->cliente) {
                auth()->user()->cliente->increment('solicitudes_realizadas');
            }

            DB::commit();

            return redirect()->route('cliente.solicitudes.show', $publicacion->id)
                ->with('success', '¡Solicitud creada exitosamente! Código: ' . $codigoSolicitud);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->withErrors([
                'error' => 'Hubo un error al crear la solicitud. Por favor, intente nuevamente.'
            ])->withInput();
        }
    }

    public function show($id)
    {
        $solicitud = Publicacion::where('cliente_id', auth()->id())
            ->with(['categoriaServicio', 'profesionalAsignado', 'postulaciones.profesional'])
            ->findOrFail($id);
            
        return view('cliente.solicitudes.show', compact('solicitud'));
    }

    public function edit($id)
    {
        $solicitud = Publicacion::where('cliente_id', auth()->id())
            ->whereIn('estado', ['pendiente', 'publicada'])
            ->findOrFail($id);
            
        $categorias = CategoriaServicio::where('activo', true)->orderBy('nombre')->get();
        
        return view('cliente.solicitudes.edit', compact('solicitud', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $solicitud = Publicacion::where('cliente_id', auth()->id())
            ->whereIn('estado', ['pendiente', 'publicada'])
            ->findOrFail($id);

        $validated = $request->validate([
            'categoria_servicio_id' => 'required|exists:categorias_servicio,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:2000',
            'direccion' => 'required|string|max:500',
            'referencia' => 'nullable|string|max:255',
            'fecha_requerida' => 'required|date|after_or_equal:today',
            'hora_preferida' => 'nullable|date_format:H:i',
            'presupuesto_estimado' => 'nullable|numeric|min:0|max:999999.99',
        ]);

        $solicitud->update($validated);

        return redirect()->route('cliente.solicitudes.show', $solicitud->id)
            ->with('success', 'Solicitud actualizada exitosamente');
    }

    public function destroy($id)
    {
        $solicitud = Publicacion::where('cliente_id', auth()->id())
            ->where('estado', 'pendiente')
            ->findOrFail($id);

        $solicitud->update(['estado' => 'cancelada']);

        return redirect()->route('cliente.solicitudes.index')
            ->with('success', 'Solicitud cancelada exitosamente');
    }
    public function aceptarPostulacion($solicitudId, $postulacionId)
    {
        try {
            $solicitud = Publicacion::where('cliente_id', auth()->id())
                ->whereIn('estado', ['publicada', 'postulaciones'])
                ->findOrFail($solicitudId);

            $postulacion = Postulacion::where('publicacion_id', $solicitudId)
                ->where('id', $postulacionId)
                ->where('estado', 'pendiente')
                ->firstOrFail();

            // Actualizar la postulación aceptada
            $postulacion->update([
                'estado' => 'aceptada',
                'aceptada_en' => now(),
            ]);

            // Rechazar las demás postulaciones
            Postulacion::where('publicacion_id', $solicitudId)
                ->where('id', '!=', $postulacionId)
                ->where('estado', 'pendiente')
                ->update([
                    'estado' => 'rechazada',
                    'rechazada_en' => now(),
                ]);

            // Actualizar la solicitud
            $solicitud->update([
                'estado' => 'asignada',
                'profesional_asignado_id' => $postulacion->profesional_id,
                'fecha_asignacion' => now(),
            ]);

            DB::commit();

            return redirect()->route('cliente.solicitudes.show', $solicitudId)
                ->with('success', '¡Profesional asignado exitosamente! Puedes contactarlo directamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al asignar el profesional']);
        }
    }
    public function rechazarPostulacion($solicitudId, $postulacionId)
    {
        try {
            $solicitud = Publicacion::where('cliente_id', auth()->id())
            ->whereIn('estado', ['publicada', 'postulaciones'])
            ->findOrFail($solicitudId);
                $postulacion = Postulacion::where('publicacion_id', $solicitudId)
            ->where('id', $postulacionId)
            ->where('estado', 'pendiente')
            ->firstOrFail();
            $postulacion->update([
                'estado' => 'rechazada',
                'rechazada_en' => now(),
            ]);

            return back()->with('success', 'Postulación rechazada');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al rechazar la postulación']);
        }
    }
}
