<?php

namespace App\Http\Controllers\Gerente;

use App\Http\Controllers\Controller;
use App\Models\Publicacion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EstadisticaController extends Controller
{
    public function index(Request $request)
    {
        $periodo = $request->get('periodo', 'mes');
        $fechaInicio = match($periodo) {
            'semana'    => Carbon::now()->subWeek(),
            'mes'       => Carbon::now()->subMonth(),
            'trimestre' => Carbon::now()->subMonths(3),
            'año'       => Carbon::now()->subYear(),
            default     => Carbon::now()->subMonth(),
        };

        // Crecimiento de usuarios
        $crecimientoUsuarios = User::where('created_at', '>=', $fechaInicio)
            ->select(DB::raw('DATE(created_at) as fecha'), DB::raw('count(*) as total'))
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();

        // Tasa de conversión (solicitudes publicadas vs finalizadas)
        $publicadas = Publicacion::where('created_at', '>=', $fechaInicio)->count();
        $finalizadas = Publicacion::where('estado', 'finalizada')
            ->where('fecha_finalizacion', '>=', $fechaInicio)
            ->count();
        $tasaConversion = $publicadas > 0 ? ($finalizadas / $publicadas) * 100 : 0;

        // Tiempo promedio de respuesta
        $tiempoPromedio = Publicacion::where('created_at', '>=', $fechaInicio)
            ->whereIn('estado', ['postulaciones', 'asignada', 'en_proceso', 'finalizada'])
            ->select(DB::raw('AVG(postulaciones_count) as promedio_postulaciones'))
            ->first();

        // Satisfacción (basado en calificaciones)
        $satisfaccion = DB::table('profesionales')
            ->avg('calificacion_promedio');

        return view('gerente.estadisticas.index', compact(
            'periodo',
            'crecimientoUsuarios',
            'tasaConversion',
            'tiempoPromedio',
            'satisfaccion',
            'publicadas',
            'finalizadas'
        ));
    }
}
