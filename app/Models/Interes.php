<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interes extends Model
{
    protected $fillable = ['nombre', 'descripcion'];
    public function personas()
    {
        return $this->belongsToMany(Persona::class);
    }
}
