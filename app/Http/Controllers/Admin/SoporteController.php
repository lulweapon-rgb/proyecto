<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SoporteController extends Controller
{
    public function index(Request $request)
    {
        $query = User::whereHas('roles', fn($q) => $q->where('nombre', 'soporte'));

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'LIKE', "%{$search}%")
                  ->orWhere('apellido_paterno', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $soportes = $query->paginate(15);

        return view('admin.soportes.index', compact('soportes'));
    }

    public function create()
    {
        return view('admin.soportes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telefono' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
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

            $roleSoporte = Role::where('nombre', 'soporte')->first();
            $user->roles()->attach($roleSoporte);

            DB::commit();

            return redirect()->route('admin.soportes.index')->with('success', 'Soporte creado exitosamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al crear soporte'])->withInput();
        }
    }

    public function edit($id)
    {
        $soporte = User::whereHas('roles', fn($q) => $q->where('nombre', 'soporte'))->findOrFail($id);
        return view('admin.soportes.edit', compact('soporte'));
    }

    public function update(Request $request, $id)
    {
        $soporte = User::whereHas('roles', fn($q) => $q->where('nombre', 'soporte'))->findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($soporte->id)],
            'telefono' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        DB::beginTransaction();

        try {
            $soporte->nombre = $validated['nombre'];
            $soporte->apellido_paterno = $validated['apellido_paterno'];
            $soporte->apellido_materno = $validated['apellido_materno'] ?? null;
            $soporte->email = $validated['email'];
            $soporte->telefono = $validated['telefono'] ?? null;

            if (!empty($validated['password'])) {
                $soporte->password = Hash::make($validated['password']);
            }

            $soporte->save();

            DB::commit();

            return redirect()->route('admin.soportes.index')->with('success', 'Soporte actualizado exitosamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al actualizar soporte'])->withInput();
        }
    }

    public function destroy($id)
    {
        $soporte = User::whereHas('roles', fn($q) => $q->where('nombre', 'soporte'))->findOrFail($id);

        DB::beginTransaction();

        try {
            $soporte->activo = false;
            $soporte->save();

            DB::commit();

            return redirect()->route('admin.soportes.index')->with('success', 'Soporte desactivado exitosamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al desactivar soporte']);
        }
    }

    public function activar($id)
    {
        $soporte = User::whereHas('roles', fn($q) => $q->where('nombre', 'soporte'))->findOrFail($id);
        $soporte->activo = true;
        $soporte->save();

        return redirect()->route('admin.soportes.index')->with('success', 'Soporte activado exitosamente');
    }
}
