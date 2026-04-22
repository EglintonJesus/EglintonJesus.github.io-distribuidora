<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodospagoModel extends Model
{
    // Nombre exacto de la tabla
    protected $table = 'METODOS_PAGO';

    // Clave primaria personalizada
    protected $primaryKey = 'ID_PAGO';

    // Auto incremento en la clave primaria
    public $incrementing = true;

    // Desactivamos timestamps porque la tabla no los tiene
    public $timestamps = false;

    // Campos asignables masivamente
    protected $fillable = ['TIPO_PAGO'];
}
