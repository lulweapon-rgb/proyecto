<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Postulacion; 

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tipo_cliente',
        'razon_social',
        'nit',
        'preferencias',
        'solicitudes_realizadas',
        'calificacion_promedio',
    ];

    protected $casts = [
        'calificacion_promedio' => 'decimal:2',
        'solicitudes_realizadas' => 'integer',
        'preferencias' => 'array',
    ];

    // Relación con User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con Publicaciones
    public function publicaciones()
    {
        return $this->hasMany(Publicacion::class, 'cliente_id', 'user_id');
    }
}
