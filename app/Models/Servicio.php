<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Servicio extends Model
{
    use HasFactory;

    protected $fillable = ['nombre','slug','descripcion','orden'];

    public function portafolios()
    {
        return $this->hasMany(Portafolio::class);
    }
}
