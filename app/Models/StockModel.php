<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockModel extends Model
{
    /** ============================================================
     *  CONFIGURACIÓN DEL MODELO
     *  ============================================================ */

    protected $table = 'STOCK_DETALLADO';
    protected $primaryKey = 'ID_STOCK';
    public $incrementing = true;
    public $timestamps = false;

    // Campos permitidos para inserción/actualización
    protected $fillable = [
        'ID_PRODUCTO',
        'ID_PRESENTACION',
        'UNIDADES_POR_PRESENTACION',
        'CANTIDAD_PAQUETES',
        'CANTIDAD_UNIDADES'
    ];

    // Tipos correctos
    protected $casts = [
        'ID_PRODUCTO' => 'integer',
        'ID_PRESENTACION' => 'integer',
        'UNIDADES_POR_PRESENTACION' => 'integer',
        'CANTIDAD_PAQUETES' => 'integer',
        'CANTIDAD_UNIDADES' => 'integer',
        'STOCK_TOTAL' => 'integer'
    ];

    /** ============================================================
     *  RELACIONES
     *  ============================================================ */

    public function producto()
    {
        return $this->belongsTo(ProductosModel::class, 'ID_PRODUCTO', 'ID_PRODUCTO');
    }

    public function presentacion()
    {
        return $this->belongsTo(PresentacionesModel::class, 'ID_PRESENTACION', 'ID_PRESENTACION');
    }

    /** ============================================================
     *  ACCESSOR (solo por seguridad)
     *  ============================================================ */

    public function getStockTotalAttribute($value)
    {
        // Si MySQL ya calculó STOCK_TOTAL (GENERATED ALWAYS)
        if (!is_null($value)) {
            return (int) $value;
        }

        // Si por alguna razón no se calculó
        return (int) $this->CANTIDAD_PAQUETES * (int) $this->UNIDADES_POR_PRESENTACION
             + (int) $this->CANTIDAD_UNIDADES;
    }

    /** ============================================================
     *  MUTADORES (validación segura)
     *  ============================================================ */

    public function setCantidadPaquetesAttribute($value)
    {
        $this->attributes['CANTIDAD_PAQUETES'] = max(0, (int) $value);
    }

    public function setCantidadUnidadesAttribute($value)
    {
        $this->attributes['CANTIDAD_UNIDADES'] = max(0, (int) $value);
    }

    public function setUnidadesPorPresentacionAttribute($value)
    {
        $this->attributes['UNIDADES_POR_PRESENTACION'] = max(1, (int) $value);
    }
}
