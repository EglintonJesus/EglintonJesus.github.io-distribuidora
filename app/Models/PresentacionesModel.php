<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresentacionesModel extends Model
{
    // Nombre exacto de la tabla
    protected $table = 'PRESENTACIONES';

    // Clave primaria
    protected $primaryKey = 'ID_PRESENTACION';

    // Auto incremento en la clave primaria
    public $incrementing = true;

    // La tabla no tiene timestamps
    public $timestamps = false;

    // Campos asignables masivamente
    protected $fillable = [
        'NOMBRE_PRESENTACION'
    ];
}
