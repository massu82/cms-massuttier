<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre','slug','logo_path','sitio_web','email','telefono','notas',
    ];

    public function portafolios()
    {
        return $this->hasMany(Portafolio::class);
    }
}
