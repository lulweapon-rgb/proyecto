<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalAdministrativo extends Model
{
    use HasFactory;

    protected $table = 'personal_administrativo';

    protected $fillable = [
        'user_id',
        'cargo',
        'departamento',
        'fecha_contratacion',
        'codigo_empleado',
        'salario',
        'permisos_especiales',
        'solicitudes_atendidas',
        'activo_sistema',
    ];

    protected $casts = [
        'fecha_contratacion' => 'date',
        'salario' => 'decimal:2',
        'solicitudes_atendidas' => 'integer',
        'activo_sistema' => 'boolean',
        'permisos_especiales' => 'array',
    ];

    // Relación con User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
