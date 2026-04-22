<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoventaModel extends Model
{
    // Nombre exacto de la tabla
    protected $table = 'TIPO_VENTA';

    // Clave primaria personalizada
    protected $primaryKey = 'ID_TIPO_VENTA';

    // Auto incremento en la clave primaria
    public $incrementing = true;

    // Desactivamos timestamps porque la tabla no los tiene
    public $timestamps = false;

    // Campos asignables masivamente
    protected $fillable = ['TIPO'];
}
