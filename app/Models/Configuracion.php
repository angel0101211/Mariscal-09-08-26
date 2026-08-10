<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';

    protected $fillable = [
        'nombre_institucion',
        'correo_contacto',
        'logo',
        'hora_entrada',
        'hora_limite',
        'hora_salida',
        'qr_mostrar_nombre',
        'qr_mostrar_grupo',
        'qr_mostrar_foto',
    ];

    protected $casts = [
        'qr_mostrar_nombre' => 'boolean',
        'qr_mostrar_grupo' => 'boolean',
        'qr_mostrar_foto' => 'boolean',
    ];

    public static function actual(): self
    {
        return static::firstOrCreate(['id' => 1]);
    }
}
