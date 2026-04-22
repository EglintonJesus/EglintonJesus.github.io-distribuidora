<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarcasModel extends Model
{
    // Nombre exacto de la tabla
    protected $table = 'MARCAS';

    // Clave primaria personalizada
    protected $primaryKey = 'ID_MARCA';

    // Auto incremento en la clave primaria
    public $incrementing = true;

    // Desactivamos timestamps porque la tabla no los tiene
    public $timestamps = false;

    // Campos asignables masivamente
    protected $fillable = ['NOMBRE_MARCA'];
}
