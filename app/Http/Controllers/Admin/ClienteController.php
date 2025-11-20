<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
   public function index(Request $request)
    {
        $query = User::whereHas('roles', function($q) {
            $q->where('nombre', 'cliente');
        });

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $search = $request->search;
                $q->where('nombre', 'LIKE', '%' . $search . '%')
                ->orWhere('apellido_paterno', 'LIKE', '%' . $search . '%')
                ->orWhere('email', 'LIKE', '%' . $search . '%');
            });
        }

        $clientes = $query->paginate(15);

        return view('admin.clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('admin.clientes.create');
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

            $roleCliente = Role::where('nombre', 'cliente')->first();

            $user->roles()->attach($roleCliente);

            DB::commit();

            return redirect()->route('admin.clientes.index')->with('success', 'Cliente creado exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al crear cliente'])->withInput();
        }
    }

    public function edit($id)
    {
        $cliente = User::whereHas('roles', function($q) {
            $q->where('nombre', 'cliente');
        })->findOrFail($id);

        return view('admin.clientes.edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        $cliente = User::whereHas('roles', function($q) {
            $q->where('nombre', 'cliente');
        })->findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'nullable|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($cliente->id)],
            'telefono' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        DB::beginTransaction();

        try {
            $cliente->nombre = $validated['nombre'];
            $cliente->apellido_paterno = $validated['apellido_paterno'];
            $cliente->apellido_materno = $validated['apellido_materno'] ?? null;
            $cliente->email = $validated['email'];
            $cliente->telefono = $validated['telefono'] ?? null;

            if (!empty($validated['password'])) {
                $cliente->password = Hash::make($validated['password']);
            }

            $cliente->save();

            DB::commit();

            return redirect()->route('admin.clientes.index')
                ->with('success', 'Cliente actualizado exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al actualizar cliente'])->withInput();
        }
    }

    public function destroy($id)
    {
        $cliente = User::whereHas('roles', function($q) {
            $q->where('nombre', 'cliente');
        })->findOrFail($id);

        DB::beginTransaction();

        try {
            $cliente->activo = false;
            $cliente->save();

            DB::commit();

            return redirect()->route('admin.clientes.index')
                ->with('success', 'Cliente desactivado exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al desactivar cliente']);
        }
    }
    public function activar($id)
    {
        $cliente = User::whereHas('roles', fn($q) => $q->where('nombre', 'cliente'))->findOrFail($id);

        $cliente->activo = true;
        $cliente->save();

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente activado exitosamente');
    }
}
