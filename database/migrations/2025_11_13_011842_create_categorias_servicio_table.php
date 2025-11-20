<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias_servicio', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->string('slug')->unique();
            $table->text('descripcion')->nullable();
            $table->string('icono')->nullable();
            $table->boolean('activo')->default(true);
            $table->integer('orden')->default(0);
            $table->timestamps();
        });

        DB::table('categorias_servicio')->insert([
            ['nombre' => 'Plomería', 'slug' => 'plomeria', 'descripcion' => 'Servicios de plomería y gasfitería', 'activo' => true, 'orden' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Electricidad', 'slug' => 'electricidad', 'descripcion' => 'Servicios eléctricos y cableado', 'activo' => true, 'orden' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Carpintería', 'slug' => 'carpinteria', 'descripcion' => 'Trabajos en madera y muebles', 'activo' => true, 'orden' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Pintura', 'slug' => 'pintura', 'descripcion' => 'Servicios de pintura y acabados', 'activo' => true, 'orden' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Albañilería', 'slug' => 'albanileria', 'descripcion' => 'Construcción y reparaciones', 'activo' => true, 'orden' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Jardinería', 'slug' => 'jardineria', 'descripcion' => 'Mantenimiento de jardines', 'activo' => true, 'orden' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Limpieza', 'slug' => 'limpieza', 'descripcion' => 'Servicios de limpieza', 'activo' => true, 'orden' => 7, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias_servicio');
    }
};
