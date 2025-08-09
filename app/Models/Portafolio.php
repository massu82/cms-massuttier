<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Portafolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo', 'slug', 'cliente_id', 'servicio_id', 'extracto', 'descripcion',
        'cover_path', 'url_demo', 'fecha_proyecto', 'destacado',
        'meta_title', 'meta_description',
    ];

    protected $casts = [
        'destacado' => 'boolean',
        'fecha_proyecto' => 'date',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }
}
