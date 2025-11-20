<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\PersonalAdministrativo;

class GerenteSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();

        try {
            $user = User::create([
                'nombre' => 'Carlos',
                'apellido_paterno' => 'García',
                'apellido_materno' => 'Ramírez',
                'email' => 'gerente@oficios.com',
                'password' => Hash::make('password'),
                'telefono' => '70123456',
                'carnet_identidad' => '7654321 LP',
                'fecha_nacimiento' => '1985-07-10',
                'genero' => 'masculino',
                'direccion' => 'Zona Central, Ave. Principal',
                'ciudad' => 'La Paz',
                'activo' => true,
            ]);

            $roleGerente = DB::table('roles')->where('nombre', 'gerente')->first();

            DB::table('user_roles')->insert([
                'user_id' => $user->id,
                'role_id' => $roleGerente->id,
                'activo' => true,
                'asignado_en' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            PersonalAdministrativo::create([
                'user_id' => $user->id,
                'cargo' => 'Gerente General',
                'departamento' => 'Gestión',
                'fecha_contratacion' => now()->subYears(2),
                'codigo_empleado' => 'GER-' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'salario' => 7000.00,
                'permisos_especiales' => ['administrar_usuarios', 'ver_reportes', 'gestionar_sistema'],
                'solicitudes_atendidas' => 0,
                'activo_sistema' => true,
            ]);

            DB::commit();

            $this->command->info('✅ Usuario Gerente creado correctamente');
            $this->command->info('📧 Email: gerente@oficios.com');
            $this->command->info('🔑 Password: password');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Error: '.$e->getMessage());
        }
    }
}
