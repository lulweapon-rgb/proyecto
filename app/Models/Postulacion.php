<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Postulacion extends Model
{
    use HasFactory;

    protected $table = 'postulaciones';

    protected $fillable = [
        'publicacion_id',
        'profesional_id',
        'mensaje',
        'precio_propuesto',
        'dias_estimados',
        'estado',
        'aceptada_en',
        'rechazada_en',
    ];

    protected $casts = [
        'precio_propuesto' => 'decimal:2',
        'dias_estimados' => 'integer',
        'aceptada_en' => 'datetime',
        'rechazada_en' => 'datetime',
    ];

    // Relaciones
    public function publicacion()
    {
        return $this->belongsTo(Publicacion::class);
    }

    public function profesional()
    {
        return $this->belongsTo(User::class, 'profesional_id');
    }
}
