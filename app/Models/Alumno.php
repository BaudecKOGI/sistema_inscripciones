<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $fillable = ['alumno', 'curso_id', 'fecha', 'estado', 'imagen'];

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }
}