<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeguimientoSolicitud extends Model
{
    use HasFactory;

    protected $table = 'seguimiento_solicitudes';

    protected $fillable = [
        'publicacion_id',
        'user_id',
        'accion',
        'estado_anterior',
        'estado_nuevo',
        'comentario',
        'datos_adicionales',
    ];

    protected $casts = [
        'datos_adicionales' => 'array',
    ];

    // Relaciones
    public function publicacion()
    {
        return $this->belongsTo(Publicacion::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
