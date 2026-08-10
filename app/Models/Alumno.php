<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alumno extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricula',
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'correo',
        'correo_tutor',
        'telefono',
        'grupo',
        'semestre',
        'turno',
        'foto',
        'estado',
    ];

    protected $casts = [
        'semestre' => 'integer',
        'estado' => 'boolean',
    ];

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido_paterno} {$this->apellido_materno}";
    }
}
