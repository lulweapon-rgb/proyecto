<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profesional extends Model
{
    use HasFactory;

    protected $table = 'profesionales';

    protected $fillable = [
        'user_id',
        'nivel_educativo',
        'titulo_profesional',
        'certificaciones',
        'años_experiencia',
        'especialidades',
        'documento_identidad',
        'certificado_antecedentes',
        'documentacion_verificada',
        'trabajos_completados',
        'calificacion_promedio',
        'total_calificaciones',
        'disponible',
        'verificado',
        'verificado_en',
    ];

    protected $casts = [
        'años_experiencia' => 'integer',
        'trabajos_completados' => 'integer',
        'calificacion_promedio' => 'decimal:2',
        'total_calificaciones' => 'integer',
        'documentacion_verificada' => 'boolean',
        'disponible' => 'boolean',
        'verificado' => 'boolean',
        'verificado_en' => 'datetime',
        'certificaciones' => 'array',
        'especialidades' => 'array',
    ];

    // Relación con User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con Postulaciones
    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class, 'profesional_id', 'user_id');
    }

    // Relación con Trabajos Asignados
    public function trabajosAsignados()
    {
        return $this->hasMany(Publicacion::class, 'profesional_asignado_id', 'user_id');
    }
}
