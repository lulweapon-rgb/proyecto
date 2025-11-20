<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->string('descripcion')->nullable();
            $table->integer('nivel_permiso')->default(1);
            $table->timestamps();
        });

        DB::table('roles')->insert([
            ['nombre' => 'cliente', 'descripcion' => 'Usuario cliente que solicita servicios', 'nivel_permiso' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'profesional', 'descripcion' => 'Profesional que ofrece servicios', 'nivel_permiso' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'soporte', 'descripcion' => 'Personal de soporte técnico', 'nivel_permiso' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'gerente', 'descripcion' => 'Gerente de operaciones', 'nivel_permiso' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'administrador', 'descripcion' => 'Administrador del sistema', 'nivel_permiso' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'superadmin', 'descripcion' => 'Super Administrador del sistema', 'nivel_permiso' => 10, 'created_at' => now(), 'updated_at' => now()],Z
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
