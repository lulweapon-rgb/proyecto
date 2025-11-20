<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profesional;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfesionalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        $query = Profesional::with('user')->whereHas('user.roles', fn($q) => $q->where('nombre', 'profesional'));

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nombre', 'LIKE', "%{$search}%")
                ->orWhere('apellido_paterno', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $profesionales = $query->paginate(15);

        return view('admin.profesionales.index', compact('profesionales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('admin.profesionales.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telefono' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'nivel_educativo' => 'nullable|string|in:primaria,secundaria,tecnico,universitario,posgrado',
            'titulo_profesional' => 'nullable|string|max:255',
            // Agrega validaciones para otros campos del profesional según necesites
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'nombre' => $validated['nombre'],
                'apellido_paterno' => $validated['apellido_paterno'],
                'apellido_materno' => $validated['apellido_materno'] ?? null,
                'email' => $validated['email'],
                'telefono' => $validated['telefono'] ?? null,
                'password' => Hash::make($validated['password']),
                'activo' => true,
            ]);

            $roleProfesional = Role::where('nombre', 'profesional')->first();
            $user->roles()->attach($roleProfesional);

            $profesional = Profesional::create([
                'user_id' => $user->id,
                'nivel_educativo' => $validated['nivel_educativo'] ?? null,
                'titulo_profesional' => $validated['titulo_profesional'] ?? null,
                // otros campos profesionales...
            ]);

            DB::commit();

            return redirect()->route('admin.profesionales.index')->with('success', 'Profesional creado');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al crear profesional'])->withInput();
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $profesional = Profesional::with('user')->findOrFail($id);

        return view('admin.profesionales.edit', compact('profesional'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $profesional = Profesional::with('user')->findOrFail($id);
        $user = $profesional->user;

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'telefono' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'nivel_educativo' => 'nullable|string|in:primaria,secundaria,tecnico,universitario,posgrado',
            'titulo_profesional' => 'nullable|string|max:255',
            // otros campos
        ]);

        DB::beginTransaction();

        try {
            $user->nombre = $validated['nombre'];
            $user->apellido_paterno = $validated['apellido_paterno'];
            $user->apellido_materno = $validated['apellido_materno'] ?? null;
            $user->email = $validated['email'];
            $user->telefono = $validated['telefono'] ?? null;

            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            $profesional->nivel_educativo = $validated['nivel_educativo'] ?? null;
            $profesional->titulo_profesional = $validated['titulo_profesional'] ?? null;
            // otros campos
            $profesional->save();

            DB::commit();

            return redirect()->route('admin.profesionales.index')->with('success', 'Profesional actualizado exitosamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al actualizar profesional'])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $profesional = Profesional::with('user')->findOrFail($id);
        $user = $profesional->user;

        DB::beginTransaction();

        try {
            $user->activo = false;
            $user->save();

            DB::commit();

            return redirect()->route('admin.profesionales.index')->with('success', 'Profesional desactivado exitosamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al desactivar profesional']);
        }
    }
    public function activar($id)
    {
        $profesional = Profesional::with('user')->findOrFail($id);
        $user = $profesional->user;

        $user->activo = true;
        $user->save();

        return redirect()->route('admin.profesionales.index')->with('success', 'Profesional activado exitosamente');
    }
}
