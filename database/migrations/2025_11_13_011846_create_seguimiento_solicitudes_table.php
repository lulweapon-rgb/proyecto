<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seguimiento_solicitudes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publicacion_id')->constrained('publicaciones')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            
            $table->string('accion');
            $table->string('estado_anterior')->nullable();
            $table->string('estado_nuevo')->nullable();
            $table->text('comentario')->nullable();
            $table->text('datos_adicionales')->nullable();
            
            $table->timestamps();
            
            $table->index('publicacion_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seguimiento_solicitudes');
    }
};
