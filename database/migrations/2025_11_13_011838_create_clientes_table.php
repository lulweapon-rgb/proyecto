<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('tipo_cliente', ['personal', 'empresa'])->default('personal');
            $table->string('razon_social')->nullable();
            $table->string('nit')->nullable();
            $table->text('preferencias')->nullable();
            $table->integer('solicitudes_realizadas')->default(0);
            $table->decimal('calificacion_promedio', 3, 2)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
