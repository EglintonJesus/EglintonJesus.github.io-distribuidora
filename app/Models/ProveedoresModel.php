<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProveedoresModel extends Model
{
    // Nombre exacto de la tabla
    protected $table = 'PROVEEDORES';

    // Clave primaria personalizada
    protected $primaryKey = 'ID_PROVEEDOR';

    // Auto incremento en la clave primaria
    public $incrementing = true;

    // Desactivamos timestamps porque la tabla no los tiene
    public $timestamps = false;

    // Campos asignables masivamente
    protected $fillable = ['NOMBRE_PROVEEDOR', 'TELEFONO', 'DIRECCION'];
}
