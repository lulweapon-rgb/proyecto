<?php

namespace App\Http\Controllers\Gerente;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('roles')->paginate(15);

        return view('gerente.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = Role::orderBy('nombre')->get();
        return view('gerente.usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'required|array|min:1',
            'roles.*' => ['integer', Rule::exists('roles', 'id')],
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'nombre' => $validated['nombre'],
                'apellido_paterno' => $validated['apellido_paterno'],
                'apellido_materno' => $validated['apellido_materno'] ?? null,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'activo' => true,
            ]);

            foreach ($validated['roles'] as $roleId) {
                $user->roles()->attach($roleId, ['activo' => true, 'asignado_en' => now()]);
            }

            DB::commit();

            return redirect()->route('gerente.usuarios.index')
                ->with('success', 'Usuario creado exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al crear el usuario'])->withInput();
        }
    }

    public function edit($id)
    {
        $usuario = User::with('roles')->findOrFail($id);
        $roles = Role::orderBy('nombre')->get();

        return view('gerente.usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($usuario->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'roles' => 'required|array|min:1',
            'roles.*' => ['integer', Rule::exists('roles', 'id')],
        ]);

        DB::beginTransaction();

        try {
            $usuario->nombre = $validated['nombre'];
            $usuario->apellido_paterno = $validated['apellido_paterno'];
            $usuario->apellido_materno = $validated['apellido_materno'] ?? null;
            $usuario->email = $validated['email'];

            if (!empty($validated['password'])) {
                $usuario->password = Hash::make($validated['password']);
            }

            $usuario->save();

            // Actualizar roles
            $usuario->roles()->sync(array_map('intval', $validated['roles']));

            DB::commit();

            return redirect()->route('gerente.usuarios.index')
                ->with('success', 'Usuario actualizado exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al actualizar el usuario'])->withInput();
        }
    }

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);

        DB::beginTransaction();

        try {
            // Desasignar todos los roles activos
            $usuario->roles()->detach();

            // Opcional: marcar usuario como inactivo en lugar de eliminar
            $usuario->activo = false;
            $usuario->save();

            DB::commit();

            return redirect()->route('gerente.usuarios.index')
                ->with('success', 'Usuario desactivado exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al desactivar el usuario']);
        }
    }
}
