<?php

namespace App\Http\Controllers\Gerente;

use App\Http\Controllers\Controller;
use App\Models\Publicacion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $tipoReporte = $request->get('tipo', 'solicitudes');
        $fechaInicio = $request->get('fecha_inicio', Carbon::now()->subMonth()->format('Y-m-d'));
        $fechaFin = $request->get('fecha_fin', Carbon::now()->format('Y-m-d'));
        $data = [];

        switch ($tipoReporte) {
            case 'solicitudes':
                $data = $this->reporteSolicitudes($fechaInicio, $fechaFin);
                break;
            case 'profesionales':
                $data = $this->reporteProfesionales();
                break;
            case 'clientes':
                $data = $this->reporteClientes();
                break;
            case 'financiero':
                $data = $this->reporteFinanciero($fechaInicio, $fechaFin);
                break;
        }

        return view('gerente.reportes.index', compact('tipoReporte', 'fechaInicio', 'fechaFin', 'data'));
    }

    private function reporteSolicitudes($fechaInicio, $fechaFin)
    {
        return [
            'por_estado' => Publicacion::whereBetween('created_at', [$fechaInicio, $fechaFin])
                ->select('estado', DB::raw('count(*) as total'))
                ->groupBy('estado')
                ->get(),
            'por_categoria' => Publicacion::whereBetween('created_at', [$fechaInicio, $fechaFin])
                ->select('categoria_servicio_id', DB::raw('count(*) as total'))
                ->groupBy('categoria_servicio_id')
                ->with('categoriaServicio')
                ->orderByDesc('total')
                ->get(),
            'tiempo_promedio' => Publicacion::whereBetween('created_at', [$fechaInicio, $fechaFin])
                ->whereNotNull('fecha_finalizacion')
                ->select(DB::raw('AVG(DATE_PART(\'epoch\', CAST(fecha_finalizacion AS timestamp) - CAST(fecha_inicio AS timestamp)) / 86400) as dias'))

                ->first(),
        ];
    }

    private function reporteProfesionales()
    {
        return [
            'ranking' => User::whereHas('roles', function ($q) {
                $q->where('nombre', 'profesional');
            })
                ->with('profesional')
                ->get()
                ->sortByDesc('profesional.trabajos_completados')
                ->take(20),
            'por_disponibilidad' => DB::table('profesionales')
                ->select('disponible', DB::raw('count(*) as total'))
                ->groupBy('disponible')
                ->get(),
            'promedio_calificacion' => DB::table('profesionales')
                ->avg('calificacion_promedio'),
        ];
    }

    private function reporteClientes()
    {
        return [
            'mas_activos' => User::whereHas('roles', function ($q) {
                $q->where('nombre', 'cliente');
            })
                ->with('cliente')
                ->get()
                ->sortByDesc('cliente.solicitudes_realizadas')
                ->take(20),
            'nuevos_mes' => User::whereHas('roles', function ($q) {
                $q->where('nombre', 'cliente');
            })
                ->where('created_at', '>=', Carbon::now()->subMonth())
                ->count(),
        ];
    }

    private function reporteFinanciero($fechaInicio, $fechaFin)
    {
        return [
            'ingresos_total' => Publicacion::whereBetween('fecha_finalizacion', [$fechaInicio, $fechaFin])
                ->where('estado', 'finalizada')
                ->sum('presupuesto_final'),
            'promedio_por_solicitud' => Publicacion::whereBetween('fecha_finalizacion', [$fechaInicio, $fechaFin])
                ->where('estado', 'finalizada')
                ->avg('presupuesto_final'),
            'por_categoria' => Publicacion::whereBetween('fecha_finalizacion', [$fechaInicio, $fechaFin])
                ->where('estado', 'finalizada')
                ->select('categoria_servicio_id', DB::raw('SUM(presupuesto_final) as total'))
                ->groupBy('categoria_servicio_id')
                ->with('categoriaServicio')
                ->orderByDesc('total')
                ->get(),
        ];
    }

    public function exportar(Request $request)
    {
        // Implementar exportación a Excel/PDF
        return back()->with('success', 'Reporte exportado exitosamente');
    }
}
