<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\PersonalAdministrativo;

class AdministradorSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();

        try {
            $user = User::create([
                'nombre' => 'Admin',
                'apellido_paterno' => 'Sistema',
                'apellido_materno' => '',
                'email' => 'admin@oficios.com',
                'password' => Hash::make('password'),
                'telefono' => '70000000',
                'carnet_identidad' => '0000000 LP',
                'fecha_nacimiento' => '1980-01-01',
                'genero' => 'masculino',
                'direccion' => 'La Paz',
                'ciudad' => 'La Paz',
                'activo' => true,
            ]);

            $roleAdmin = DB::table('roles')->where('nombre', 'administrador')->first();

            DB::table('user_roles')->insert([
                'user_id' => $user->id,
                'role_id' => $roleAdmin->id,
                'activo' => true,
                'asignado_en' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            PersonalAdministrativo::create([
                'user_id' => $user->id,
                'cargo' => 'Administrador General',
                'departamento' => 'Administración',
                'fecha_contratacion' => now()->subYear(),
                'codigo_empleado' => 'ADM-' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'salario' => 10000.00,
                'permisos_especiales' => ['full_access'],
                'solicitudes_atendidas' => 0,
                'activo_sistema' => true,
            ]);

            DB::commit();

            $this->command->info('✅ Usuario Administrador creado exitosamente');
            $this->command->info('📧 Email: admin@oficios.com');
            $this->command->info('🔑 Password: password');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Error: '.$e->getMessage());
        }
    }
}
