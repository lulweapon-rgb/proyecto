<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Cliente;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            // Datos de users
            'nombre' => ['required', 'string', 'max:255'],
            'apellido_paterno' => ['required', 'string', 'max:255'],
            'apellido_materno' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'telefono' => ['required', 'string', 'max:20'],
            'carnet_identidad' => ['required', 'string', 'max:20', 'unique:users'],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
            'genero' => ['required', 'in:masculino,femenino,otro'],
            'direccion' => ['required', 'string', 'max:500'],
            'ciudad' => ['required', 'string', 'max:255'],
            
            // Datos específicos de cliente
            'tipo_cliente' => ['required', 'in:personal,empresa'],
            'razon_social' => ['nullable', 'required_if:tipo_cliente,empresa', 'string', 'max:255'],
            'nit' => ['nullable', 'required_if:tipo_cliente,empresa', 'string', 'max:20'],
        ], [
            // Mensajes personalizados
            'nombre.required' => 'El nombre es obligatorio',
            'apellido_paterno.required' => 'El apellido paterno es obligatorio',
            'email.required' => 'El correo electrónico es obligatorio',
            'email.unique' => 'Este correo ya está registrado',
            'password.required' => 'La contraseña es obligatoria',
            'password.confirmed' => 'Las contraseñas no coinciden',
            'telefono.required' => 'El teléfono es obligatorio',
            'carnet_identidad.required' => 'El carnet de identidad es obligatorio',
            'carnet_identidad.unique' => 'Este carnet de identidad ya está registrado',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy',
            'genero.required' => 'El género es obligatorio',
            'direccion.required' => 'La dirección es obligatoria',
            'ciudad.required' => 'La ciudad es obligatoria',
            'tipo_cliente.required' => 'Debe seleccionar el tipo de cliente',
            'razon_social.required_if' => 'La razón social es obligatoria para empresas',
            'nit.required_if' => 'El NIT es obligatorio para empresas',
        ]);

        DB::beginTransaction();

        try {
            // Crear el usuario
            $user = User::create([
                'nombre' => $request->nombre,
                'apellido_paterno' => $request->apellido_paterno,
                'apellido_materno' => $request->apellido_materno,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'telefono' => $request->telefono,
                'carnet_identidad' => $request->carnet_identidad,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'genero' => $request->genero,
                'direccion' => $request->direccion,
                'ciudad' => $request->ciudad,
                'activo' => true,
            ]);

            // Obtener el rol de cliente
            $roleCliente = DB::table('roles')->where('nombre', 'cliente')->first();

            // Asignar el rol de cliente
            DB::table('user_roles')->insert([
                'user_id' => $user->id,
                'role_id' => $roleCliente->id,
                'activo' => true,
                'asignado_en' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Crear el registro de cliente
            Cliente::create([
                'user_id' => $user->id,
                'tipo_cliente' => $request->tipo_cliente,
                'razon_social' => $request->tipo_cliente === 'empresa' ? $request->razon_social : null,
                'nit' => $request->tipo_cliente === 'empresa' ? $request->nit : null,
                'solicitudes_realizadas' => 0,
                'calificacion_promedio' => 0.00,
            ]);

            DB::commit();

            event(new Registered($user));

            Auth::login($user);

            return redirect(route('dashboard', absolute: false));

        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->withErrors([
                'error' => 'Hubo un error al crear la cuenta. Por favor, intente nuevamente.'
            ])->withInput();
        }
    }
}
