<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar si ya existe el superadmin
        $existingSuperAdmin = User::where('email', 'superadmin@oficios.com')->first();
        
        if ($existingSuperAdmin) {
            $this->command->info('El SuperAdmin ya existe.');
            return;
        }

        // Crear el usuario SuperAdmin
        $user = User::create([
            'nombre' => 'Super',
            'apellido_paterno' => 'Admin',
            'apellido_materno' => 'Sistema',
            'email' => 'superadmin@oficios.com',
            'password' => Hash::make('SuperAdmin123!'), // Cambiar en producción
            'telefono' => '70000000',
            'carnet_identidad' => '0000000',
            'fecha_nacimiento' => '1990-01-01',
            'genero' => 'otro',
            'direccion' => 'Oficina Central',
            'ciudad' => 'La Paz',
            'activo' => true,
            'email_verified_at' => now(),
        ]);

        // Asignar rol de superadmin
        $roleSuperAdmin = Role::where('nombre', 'superadmin')->first();
        
        if ($roleSuperAdmin) {
            $user->roles()->attach($roleSuperAdmin->id);
            $this->command->info('SuperAdmin creado exitosamente.');
        } else {
            $this->command->error('El rol superadmin no existe. Ejecuta primero RoleSeeder.');
        }
    }
}