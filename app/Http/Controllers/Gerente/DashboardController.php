<?php

namespace App\Http\Controllers\Gerente;

use App\Http\Controllers\Controller;
use App\Models\Publicacion;
use App\Models\User;
use App\Models\Postulacion;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Estadísticas generales
        $stats = [
            'total_solicitudes' => Publicacion::count(),
            'solicitudes_activas' => Publicacion::whereIn('estado', ['publicada', 'postulaciones', 'asignada', 'en_proceso'])->count(),
            'solicitudes_finalizadas' => Publicacion::where('estado', 'finalizada')->count(),
            'solicitudes_canceladas' => Publicacion::where('estado', 'cancelada')->count(),
            
            'total_clientes' => User::whereHas('roles', function($q) {
                $q->where('nombre', 'cliente');
            })->count(),
            
            'total_profesionales' => User::whereHas('roles', function($q) {
                $q->where('nombre', 'profesional');
            })->count(),
            
            'profesionales_activos' => User::whereHas('roles', function($q) {
                $q->where('nombre', 'profesional');
            })->whereHas('profesional', function($q) {
                $q->where('disponible', true);
            })->count(),
            
            'postulaciones_pendientes' => Postulacion::where('estado', 'pendiente')->count(),
        ];

        // Ingresos estimados (basado en presupuestos)
        $stats['ingresos_estimados'] = Publicacion::where('estado', 'finalizada')
            ->sum('presupuesto_final');

        // Solicitudes por día (últimos 30 días)
        $solicitudesPorDia = Publicacion::where('created_at', '>=', Carbon::now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as fecha'), DB::raw('count(*) as total'))
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();

        // Top categorías
        $topCategorias = Publicacion::select('categoria_servicio_id', DB::raw('count(*) as total'))
            ->groupBy('categoria_servicio_id')
            ->orderByDesc('total')
            ->limit(5)
            ->with('categoriaServicio')
            ->get();

        // Profesionales top (más trabajos completados)
        $topProfesionales = User::whereHas('roles', function($q) {
                $q->where('nombre', 'profesional');
            })
            ->whereHas('profesional')
            ->with('profesional')
            ->get()
            ->sortByDesc('profesional.trabajos_completados')
            ->take(5);

        return view('gerente.dashboard.index', compact('stats', 'solicitudesPorDia', 'topCategorias', 'topProfesionales'));
    }
}