<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    /**
     * Mostrar la página de bienvenida (welcome) pública.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function welcome(Request $request)
    {
        // Métricas básicas de profesionales
        $stats = [
            'total_profesionales' => User::whereHas('roles', fn($q) => $q->where('nombre', 'profesional'))->count(),
            'profesionales_activos' => User::whereHas('roles', fn($q) => $q->where('nombre', 'profesional'))
                                            ->where('activo', true)
                                            ->count(),
        ];

        // Lista paginada de profesionales activos con su info profesional relacionada
        $profesionales = User::whereHas('roles', fn($q) => $q->where('nombre', 'profesional'))
                             ->where('activo', true)
                             ->with('profesional') // carga relación profesional para más detalles
                             ->paginate(10);

        // Retorna la vista welcome con datos
        return view('welcome', compact('stats', 'profesionales'));
    }
}
