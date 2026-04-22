<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientesModel extends Model
{
    // Nombre exacto de la tabla
    protected $table = 'CLIENTES';

    // Clave primaria personalizada
    protected $primaryKey = 'ID_CLIENTE';

    // Indica que la clave primaria es autoincremental
    public $incrementing = true;

    // Desactivar timestamps (porque la tabla no tiene created_at ni updated_at)
    public $timestamps = false;

    // Tipo de clave primaria (entero)
    protected $keyType = 'int';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'TIPO_DOCUMENTO',
        'DNI',
        'NOMBRES',
        'APELLIDOS',
        'TELEFONO',
        'DIRECCION',
        'CORREO'
    ];
}
