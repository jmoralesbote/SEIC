<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function maestro()
    {
        return $this->belongsTo(Maestro::class);
    }

    public function alumnos()
    {
        return $this->hasMany(Alumno::class);
    }
}
