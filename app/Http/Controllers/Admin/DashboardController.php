<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Publicacion;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_usuarios' => User::count(),
            'usuarios_activos' => User::where('activo', true)->count(),
            'total_roles' => Role::count(),
            'total_solicitudes' => Publicacion::count(),
            'solicitudes_hoy' => Publicacion::whereDate('created_at', today())->count(),
            'soportes_activos' => User::whereHas('roles', fn($q) => $q->where('nombre', 'soporte'))
            ->where('activo', true)
            ->count(),
        ];

        $usuariosPorRol = DB::table('user_roles')
            ->join('roles', 'user_roles.role_id', '=', 'roles.id')
            ->select('roles.nombre', DB::raw('count(*) as total'))
            ->where('user_roles.activo', true)
            ->groupBy('roles.nombre')
            ->get();

        $actividadReciente = Publicacion::with(['cliente', 'categoriaServicio'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard.index', compact('stats', 'usuariosPorRol', 'actividadReciente'));
    }
}