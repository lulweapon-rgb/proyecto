<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfesionalesController extends Controller  
{
    public function show($id)
    {
        // Buscar el usuario profesional
        $profesional = User::with('profesional')
            ->whereHas('roles', function($query) {
                $query->where('nombre', 'profesional');
            })
            ->where('activo', 1)
            ->findOrFail($id);

        return view('profesionales.show', compact('profesional'));
    }
}