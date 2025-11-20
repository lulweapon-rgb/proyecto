<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_administrativo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('cargo')->nullable();
            $table->string('departamento')->nullable();
            $table->date('fecha_contratacion')->nullable();
            $table->string('codigo_empleado')->unique()->nullable();
            $table->decimal('salario', 10, 2)->nullable();
            $table->text('permisos_especiales')->nullable();
            $table->integer('solicitudes_atendidas')->default(0);
            $table->boolean('activo_sistema')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_administrativo');
    }
};
