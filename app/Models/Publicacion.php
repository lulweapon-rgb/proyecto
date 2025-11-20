<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publicacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'publicaciones';

    protected $fillable = [
        'codigo_solicitud',
        'cliente_id',
        'categoria_servicio_id',
        'profesional_asignado_id',
        'titulo',
        'descripcion',
        'direccion',
        'referencia',
        'latitud',
        'longitud',
        'fecha_requerida',
        'hora_preferida',
        'fecha_asignacion',
        'fecha_inicio',
        'fecha_finalizacion',
        'presupuesto_estimado',
        'presupuesto_final',
        'estado',
        'postulaciones_count',
        'notas_internas',
        'prioridad',
        'archivos_adjuntos',
    ];

    protected $casts = [
        'fecha_requerida' => 'date',
        'fecha_asignacion' => 'date',
        'fecha_inicio' => 'date',
        'fecha_finalizacion' => 'date',
        'presupuesto_estimado' => 'decimal:2',
        'presupuesto_final' => 'decimal:2',
        'postulaciones_count' => 'integer',
        'prioridad' => 'integer',
        'archivos_adjuntos' => 'array',
    ];

    // Relaciones
    public function cliente()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }

    public function profesionalAsignado()
    {
        return $this->belongsTo(User::class, 'profesional_asignado_id');
    }

    public function categoriaServicio()
    {
        return $this->belongsTo(CategoriaServicio::class);
    }

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class);
    }

    public function seguimientos()
    {
        return $this->hasMany(SeguimientoSolicitud::class);
    }
}
