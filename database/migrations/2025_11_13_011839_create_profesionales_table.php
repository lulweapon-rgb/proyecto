<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profesionales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            $table->enum('nivel_educativo', ['primaria', 'secundaria', 'tecnico', 'universitario', 'posgrado'])->nullable();
            $table->string('titulo_profesional')->nullable();
            $table->text('certificaciones')->nullable();
            $table->integer('años_experiencia')->default(0);
            $table->text('especialidades')->nullable();
            
            $table->string('documento_identidad')->nullable();
            $table->string('certificado_antecedentes')->nullable();
            $table->boolean('documentacion_verificada')->default(false);
            
            $table->integer('trabajos_completados')->default(0);
            $table->decimal('calificacion_promedio', 3, 2)->default(0.00);
            $table->integer('total_calificaciones')->default(0);
            
            $table->boolean('disponible')->default(true);
            $table->boolean('verificado')->default(false);
            $table->timestamp('verificado_en')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profesionales');
    }
};
