<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriasModel extends Model
{
    // Nombre exacto de la tabla
    protected $table = 'CATEGORIAS';

    // Clave primaria personalizada
    protected $primaryKey = 'ID_CATEGORIA';

    // Auto incremento en la clave primaria
    public $incrementing = true;

    // Desactivamos timestamps porque la tabla no los tiene
    public $timestamps = false;

    // Campos asignables masivamente
    protected $fillable = ['NOMBRE_CATEGORIA'];
}
