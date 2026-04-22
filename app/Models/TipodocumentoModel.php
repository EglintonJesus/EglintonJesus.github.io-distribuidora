<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipodocumentoModel extends Model
{
    // Nombre exacto de la tabla
    protected $table = 'TIPO_DOCUMENTO';

    // Clave primaria personalizada
    protected $primaryKey = 'ID_DOCUMENTO';

    // Auto incremento en la clave primaria
    public $incrementing = true;

    // Desactivamos timestamps porque la tabla no los tiene
    public $timestamps = false;

    // Campos asignables masivamente
    protected $fillable = ['TIPO'];
}
