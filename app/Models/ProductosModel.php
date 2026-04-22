<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductosModel extends Model
{
    protected $table = 'PRODUCTOS';
    protected $primaryKey = 'ID_PRODUCTO';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'NOMBRE_PRODUCTO',
        'DESCRIPCION',
        'PRECIO_MAYOR',
        'PRECIO_MENOR',
        'STOCK_UNIDADES',
        'STOCK_PAQUETES',
        'ID_CATEGORIA',
        'ID_PRESENTACION',
        'ID_MARCA',
        'ID_PROVEEDOR'
    ];

    protected $casts = [
        'PRECIO_MAYOR'     => 'float',
        'PRECIO_MENOR'     => 'float',
        'STOCK_UNIDADES'   => 'integer',
        'STOCK_PAQUETES'   => 'integer',
        'ID_CATEGORIA'     => 'integer',
        'ID_PRESENTACION'  => 'integer',
        'ID_MARCA'         => 'integer',
        'ID_PROVEEDOR'     => 'integer',
    ];

    // Relaciones
    public function categoria()
    {
        return $this->belongsTo(CategoriasModel::class, 'ID_CATEGORIA', 'ID_CATEGORIA');
    }

    public function presentacion()
    {
        return $this->belongsTo(PresentacionesModel::class, 'ID_PRESENTACION', 'ID_PRESENTACION');
    }

    public function marca()
    {
        return $this->belongsTo(MarcasModel::class, 'ID_MARCA', 'ID_MARCA');
    }

    public function proveedor()
    {
        return $this->belongsTo(ProveedoresModel::class, 'ID_PROVEEDOR', 'ID_PROVEEDOR');
    }
}
