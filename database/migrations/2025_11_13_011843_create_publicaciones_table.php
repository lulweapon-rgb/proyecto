<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publicaciones', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_solicitud')->unique();
            $table->foreignId('cliente_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('categoria_servicio_id')->constrained('categorias_servicio');
            $table->foreignId('profesional_asignado_id')->nullable()->constrained('users')->onDelete('set null');
            
            $table->string('titulo');
            $table->text('descripcion');
            $table->text('direccion');
            $table->string('referencia')->nullable();
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            
            $table->date('fecha_requerida');
            $table->time('hora_preferida')->nullable();
            $table->date('fecha_asignacion')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_finalizacion')->nullable();
            
            $table->decimal('presupuesto_estimado', 10, 2)->nullable();
            $table->decimal('presupuesto_final', 10, 2)->nullable();
            
            $table->enum('estado', [
                'pendiente',
                'publicada',
                'postulaciones',
                'asignada',
                'en_proceso',
                'finalizada',
                'cancelada',
                'rechazada'
            ])->default('pendiente');
            
            $table->integer('postulaciones_count')->default(0);
            $table->text('notas_internas')->nullable();
            $table->integer('prioridad')->default(1);
            $table->text('archivos_adjuntos')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('codigo_solicitud');
            $table->index('estado');
            $table->index(['cliente_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publicaciones');
    }
};
