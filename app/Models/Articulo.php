<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Articulo extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'slug',
        'categoria',
        'contenido',
        'imagen_portada',
        'publicado',
        'tiempo_lectura',
        'autor_id',
    ];

    protected $casts = [
        'publicado' => 'boolean',
        'tiempo_lectura' => 'integer',
    ];

    /**
     * Boot del modelo
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($articulo) {
            if (empty($articulo->slug)) {
                $articulo->slug = Str::slug($articulo->titulo);
            }
        });
    }

    /**
     * Relación con el autor (User)
     */
    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autor_id');
    }

    /**
     * Scope para artículos publicados
     */
    public function scopePublicados($query)
    {
        return $query->where('publicado', true);
    }

    /**
     * Scope para filtrar por categoría
     */
    public function scopeCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    /**
     * Scope para buscar en título y contenido
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function($q) use ($termino) {
            $q->where('titulo', 'like', '%' . $termino . '%')
              ->orWhere('contenido', 'like', '%' . $termino . '%');
        });
    }

    /**
     * Obtener la URL de la imagen de portada
     */
    public function getImagenPortadaUrlAttribute()
    {
        if ($this->imagen_portada) {
            return asset('storage/' . $this->imagen_portada);
        }
        return null;
    }

    /**
     * Obtener un resumen del contenido
     */
    public function getResumenAttribute($length = 150)
    {
        $texto = strip_tags($this->contenido);
        return Str::limit($texto, $length);
    }
}

