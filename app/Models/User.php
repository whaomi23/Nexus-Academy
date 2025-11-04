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
        'name',
        'apellido_paterno',
        'apellido_materno',
        'email',
        'password',
        'rol',
        'status',
        'solicitud_marketing',
        'motivo_solicitud_marketing',
        'experiencia_solicitud_marketing',
        'comentario_solicitud_marketing',
        'motivo_rechazo_marketing',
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
        ];
    }

    /**
     * Obtener el nombre completo del usuario
     */
    public function getNombreCompletoAttribute()
    {
        $nombre = $this->name;
        if ($this->apellido_paterno) {
            $nombre .= ' ' . $this->apellido_paterno;
        }
        if ($this->apellido_materno) {
            $nombre .= ' ' . $this->apellido_materno;
        }
        return $nombre;
    }

    /**
     * Verificar si el usuario es administrador
     */
    public function isAdmin()
    {
        return $this->rol === 'administrador';
    }

    /**
     * Verificar si el usuario es marketing
     */
    public function isMarketing()
    {
        return $this->rol === 'marketing';
    }

    /**
     * Verificar si el usuario es usuario normal
     */
    public function isUsuario()
    {
        return $this->rol === 'usuario' || empty($this->rol);
    }

    /**
     * Verificar si el usuario está activo
     */
    public function isActivo()
    {
        return $this->status === 'activo';
    }

    /**
     * Relación con artículos creados
     */
    public function articulos()
    {
        return $this->hasMany(Articulo::class, 'autor_id');
    }
}
