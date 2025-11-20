<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Profesional;

class ProfesionalSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();

        try {
            // Crear el usuario
            $user = User::create([
                'nombre' => 'Juan',
                'apellido_paterno' => 'Pérez',
                'apellido_materno' => 'González',
                'email' => 'profesional@oficios.com',
                'password' => Hash::make('password'),
                'telefono' => '70123456',
                'carnet_identidad' => '1234567 LP',
                'fecha_nacimiento' => '1990-05-15',
                'genero' => 'masculino',
                'direccion' => 'Zona Sur, Calle 21',
                'ciudad' => 'La Paz',
                'activo' => true,
            ]);

            // Obtener el rol de profesional
            $roleProfesional = DB::table('roles')->where('nombre', 'profesional')->first();

            // Asignar el rol
            DB::table('user_roles')->insert([
                'user_id' => $user->id,
                'role_id' => $roleProfesional->id,
                'activo' => true,
                'asignado_en' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Crear el perfil de profesional con valores CORRECTOS
            Profesional::create([
                'user_id' => $user->id,
                'nivel_educativo' => 'tecnico', // ✅ CAMBIO AQUÍ
                'titulo_profesional' => 'Electricista Certificado',
                'certificaciones' => json_encode(['Instalaciones Eléctricas', 'Sistemas de Seguridad']),
                'años_experiencia' => 8,
                'especialidades' => json_encode(['Instalaciones Eléctricas', 'Reparaciones Generales', 'Instalación de Electrodomésticos']),
                'documento_identidad' => '1234567 LP',
                'documentacion_verificada' => true,
                'trabajos_completados' => 45,
                'calificacion_promedio' => 4.8,
                'total_calificaciones' => 35,
                'disponible' => true,
                'verificado' => true,
                'verificado_en' => now(),
            ]);

            DB::commit();

            $this->command->info('✅ Profesional creado exitosamente!');
            $this->command->info('📧 Email: profesional@oficios.com');
            $this->command->info('🔑 Password: password');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Error: ' . $e->getMessage());
        }
    }
}
