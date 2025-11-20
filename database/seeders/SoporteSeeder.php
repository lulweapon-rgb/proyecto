<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\PersonalAdministrativo;

class SoporteSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();

        try {
            // Crear el usuario
            $user = User::create([
                'nombre' => 'María',
                'apellido_paterno' => 'Rodríguez',
                'apellido_materno' => 'López',
                'email' => 'soporte@oficios.com',
                'password' => Hash::make('password'),
                'telefono' => '70987654',
                'carnet_identidad' => '9876543 LP',
                'fecha_nacimiento' => '1995-03-20',
                'genero' => 'femenino',
                'direccion' => 'Zona Central, Calle 10',
                'ciudad' => 'La Paz',
                'activo' => true,
            ]);

            // Obtener el rol de soporte
            $roleSoporte = DB::table('roles')->where('nombre', 'soporte')->first();

            if (!$roleSoporte) {
                throw new \Exception('El rol "soporte" no existe en la base de datos');
            }

            // Asignar el rol
            DB::table('user_roles')->insert([
                'user_id' => $user->id,
                'role_id' => $roleSoporte->id,
                'activo' => true,
                'asignado_en' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Crear el registro de personal administrativo
            PersonalAdministrativo::create([
                'user_id' => $user->id,
                'cargo' => 'Agente de Soporte',
                'departamento' => 'Atención al Cliente',
                'fecha_contratacion' => now()->subMonths(6),
                'codigo_empleado' => 'SOP-' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'salario' => 3500.00,
                'permisos_especiales' => ['gestionar_solicitudes', 'cambiar_estados', 'eliminar_contenido'],
                'solicitudes_atendidas' => 0,
                'activo_sistema' => true,
            ]);

            DB::commit();

            $this->command->info('✅ Usuario de Soporte creado exitosamente!');
            $this->command->info('');
            $this->command->info('📧 Email: soporte@oficios.com');
            $this->command->info('🔑 Password: password');
            $this->command->info('👤 Nombre: María Rodríguez López');
            $this->command->info('💼 Cargo: Agente de Soporte');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Error: ' . $e->getMessage());
        }
    }
}