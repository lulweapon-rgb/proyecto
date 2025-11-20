<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdministradorController extends Controller
{
    /**
     * Mostrar listado de administradores
     */
    public function index()
    {
        $administradores = User::whereHas('roles', fn($q) => $q->where('nombre', 'administrador'))
            ->with('roles')
            ->latest()
            ->paginate(10);

        return view('superadmin.administradores.index', compact('administradores'));
    }

    /**
     * Mostrar formulario para crear administrador
     */
    public function create()
    {
        return view('superadmin.administradores.create');
    }

    /**
     * Guardar nuevo administrador
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'telefono' => ['required', 'string', 'max:20'],
            'carnet_identidad' => ['required', 'string', 'max:20', 'unique:users'],
            'fecha_nacimiento' => ['required', 'date'],
            'genero' => ['required', 'in:masculino,femenino,otro'],
            'direccion' => ['required', 'string', 'max:255'],
            'ciudad' => ['required', 'string', 'max:100'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Crear usuario
        $user = User::create([
            'nombre' => $validated['nombre'],
            'apellido_paterno' => $validated['apellido_paterno'],
            'apellido_materno' => $validated['apellido_materno'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'],
            'carnet_identidad' => $validated['carnet_identidad'],
            'fecha_nacimiento' => $validated['fecha_nacimiento'],
            'genero' => $validated['genero'],
            'direccion' => $validated['direccion'],
            'ciudad' => $validated['ciudad'],
            'password' => Hash::make($validated['password']),
            'activo' => true,
        ]);

        // Asignar rol de administrador
        $rolAdministrador = Role::where('nombre', 'administrador')->first();
        $user->roles()->attach($rolAdministrador->id);

        return redirect()
            ->route('superadmin.administradores.index')
            ->with('success', 'Administrador creado exitosamente.');
    }

    /**
     * Mostrar administrador específico
     */
    public function show($id)
    {
        $administrador = User::whereHas('roles', fn($q) => $q->where('nombre', 'administrador'))
            ->with('roles')
            ->findOrFail($id);

        return view('superadmin.administradores.show', compact('administrador'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        $administrador = User::whereHas('roles', fn($q) => $q->where('nombre', 'administrador'))
            ->findOrFail($id);

        return view('superadmin.administradores.edit', compact('administrador'));
    }

    /**
     * Actualizar administrador
     */
    public function update(Request $request, $id)
    {
        $administrador = User::whereHas('roles', fn($q) => $q->where('nombre', 'administrador'))
            ->findOrFail($id);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
            'telefono' => ['required', 'string', 'max:20'],
            'carnet_identidad' => ['required', 'string', 'max:20', 'unique:users,carnet_identidad,' . $id],
            'fecha_nacimiento' => ['required', 'date'],
            'genero' => ['required', 'in:masculino,femenino,otro'],
            'direccion' => ['required', 'string', 'max:255'],
            'ciudad' => ['required', 'string', 'max:100'],
            'activo' => ['boolean'],
        ]);

        $administrador->update($validated);

        return redirect()
            ->route('superadmin.administradores.show', $administrador)
            ->with('success', 'Administrador actualizado exitosamente.');
    }

    /**
     * Eliminar administrador
     */
    public function destroy($id)
    {
        $administrador = User::whereHas('roles', fn($q) => $q->where('nombre', 'administrador'))
            ->findOrFail($id);

        $administrador->delete();

        return redirect()
            ->route('superadmin.administradores.index')
            ->with('success', 'Administrador eliminado exitosamente.');
    }
}
