<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NexusAcademyContact extends Model
{
    use HasFactory;

    protected $table = 'kibi_contacts';

    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'asunto',
        'mensaje',
        'tipo_solicitud',
        'status',
        'contacted_at',
        'demo_programada',
        'informacion_adicional',
        'notas',
    ];

    protected $casts = [
        'contacted_at' => 'datetime',
        'demo_programada' => 'datetime',
        'informacion_adicional' => 'array',
        'notas' => 'array',
    ];

    /**
     * Obtener el nombre completo del contacto
     */
    public function getNombreCompletoAttribute()
    {
        $nombre = $this->nombre;
        $apellidos = $this->apellidos;
        
        if ($apellidos) {
            return trim($nombre . ' ' . $apellidos);
        }
        
        return $nombre;
    }

    /**
     * Accessors para información adicional almacenada en JSON
     */
    public function getApellidosAttribute()
    {
        return $this->informacion_adicional['apellidos'] ?? null;
    }

    public function getInstitucionAttribute()
    {
        return $this->informacion_adicional['institucion'] ?? null;
    }

    public function getPuestoAttribute()
    {
        return $this->informacion_adicional['puesto'] ?? null;
    }

    public function getCiudadAttribute()
    {
        return $this->informacion_adicional['ciudad'] ?? null;
    }

    public function getEstadoAttribute()
    {
        return $this->informacion_adicional['estado'] ?? null;
    }

    public function getSitioWebAttribute()
    {
        return $this->informacion_adicional['sitio_web'] ?? null;
    }

    public function getWhatsappAttribute()
    {
        return $this->informacion_adicional['whatsapp'] ?? false;
    }

    public function getEmailContactAttribute()
    {
        return $this->informacion_adicional['email_contact'] ?? false;
    }

    public function getTipoSolicitudAttribute()
    {
        // Primero intentar leer de la columna, si no existe, leer de informacion_adicional (backward compatibility)
        return $this->attributes['tipo_solicitud'] ?? $this->informacion_adicional['tipo_solicitud'] ?? null;
    }

    public function getCelularAttribute()
    {
        return $this->telefono;
    }

    /**
     * Obtener el tipo de solicitud formateado
     */
    public function getTipoSolicitudFormateadoAttribute()
    {
        $tipo = $this->tipo_solicitud;
        $map = [
            'experiencia_vr' => 'Experiencia VR',
            'demo' => 'Solicitar Demo',
            'precios' => 'Consulta de Precios',
            'soporte' => 'Soporte Técnico',
            'general' => 'Consulta General',
        ];
        return $map[$tipo] ?? 'Contacto';
    }

    /**
     * Scope para filtrar por status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope para contactos pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('status', 'pendiente');
    }

    /**
     * Scope para contactos contactados
     */
    public function scopeContactados($query)
    {
        return $query->where('status', 'contactado');
    }
}

