<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'email',
        'password',
        'telefono',
        'carnet_identidad',
        'fecha_nacimiento',
        'genero',
        'direccion',
        'ciudad',
        'foto_perfil',
        'activo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'fecha_nacimiento' => 'date',
            'activo' => 'boolean',
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles')
            ->withPivot('activo', 'asignado_en')
            ->withTimestamps();
    }

    public function cliente()
    {
        return $this->hasOne(Cliente::class);
    }

    public function profesional()
    {
        return $this->hasOne(Profesional::class);
    }

    public function personalAdministrativo()
    {
        return $this->hasOne(PersonalAdministrativo::class);
    }

    
    public function publicaciones()
    {
        return $this->hasMany(Publicacion::class, 'cliente_id');
    }

    public function trabajosAsignados()
    {
        return $this->hasMany(Publicacion::class, 'profesional_asignado_id');
    }

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class, 'profesional_id');
    }
    // ===== MÉTODOS DE ROLES =====
    
    public function hasRole($roleName)
    {
        return $this->roles()->where('nombre', $roleName)->where('activo', true)->exists();
    }

    public function hasAnyRole($roles)
    {
        if (is_array($roles)) {
            return $this->roles()->whereIn('nombre', $roles)->where('activo', true)->exists();
        }
        return $this->hasRole($roles);
    }

    public function getPrimaryRole()
    {
        // Obtener el rol con mayor nivel de permiso
        return $this->roles()
            ->where('activo', true)
            ->orderBy('nivel_permiso', 'desc')
            ->first();
    }

    public function isSuperAdmin()
    {
        return $this->hasRole('superadmin');
    }

    public function isAdmin()
    {
        return $this->hasRole('administrador');
    }

    public function isGerente()
    {
        return $this->hasRole('gerente');
    }

    public function isSoporte()
    {
        return $this->hasRole('soporte');
    }

    public function isProfesional()
    {
        return $this->hasRole('profesional');
    }

    public function isCliente()
    {
        return $this->hasRole('cliente:class');
    }

    // Método helper para obtener el nombre completo
    public function getNombreCompletoAttribute()
    {
        return trim("{$this->nombre} {$this->apellido_paterno} {$this->apellido_materno}");
    }

}
