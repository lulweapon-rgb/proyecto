<?php

namespace App\Http\Controllers\Profesional;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerfilController extends Controller
{
    public function edit()
    {
        $profesional = auth()->user()->profesional;
        
        if (!$profesional) {
            return redirect()->route('dashboard')
                ->withErrors(['error' => 'No tienes un perfil de profesional']);
        }

        return view('profesional.perfil.edit', compact('profesional'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nivel_educativo' => 'nullable|string|max:100',
            'titulo_profesional' => 'nullable|string|max:200',
            'años_experiencia' => 'nullable|integer|min:0|max:50',
            'especialidades' => 'nullable|array',
            'disponible' => 'required|boolean',
        ]);

        $profesional = auth()->user()->profesional;

        if (!$profesional) {
            return back()->withErrors(['error' => 'No tienes un perfil de profesional']);
        }

        $profesional->update($validated);

        return back()->with('success', 'Perfil actualizado exitosamente');
    }
}
