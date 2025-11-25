<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function grupo(){
        return $this->belongsTo(Grupo::class);
    }

    public function tutor(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function calificaciones(){
        return $this->hasMany(Calificacion::class);
    }
}
