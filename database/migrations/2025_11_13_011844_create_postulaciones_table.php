<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postulaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publicacion_id')->constrained('publicaciones')->onDelete('cascade');
            $table->foreignId('profesional_id')->constrained('users')->onDelete('cascade');
            
            $table->text('mensaje')->nullable();
            $table->decimal('precio_propuesto', 10, 2)->nullable();
            $table->integer('dias_estimados')->nullable();
            
            $table->enum('estado', [
                'pendiente',
                'aceptada',
                'rechazada',
                'cancelada'
            ])->default('pendiente');
            
            $table->timestamp('aceptada_en')->nullable();
            $table->timestamp('rechazada_en')->nullable();
            
            $table->timestamps();
            
            $table->unique(['publicacion_id', 'profesional_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postulaciones');
    }
};
