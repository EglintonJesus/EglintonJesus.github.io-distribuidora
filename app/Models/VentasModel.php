<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentasModel extends Model
{
    // Nombre exacto de la tabla
    protected $table = 'VENTAS';

    // Clave primaria personalizada
    protected $primaryKey = 'ID_VENTA';

    // Auto incremento en la clave primaria
    public $incrementing = true;

    // La tabla no tiene created_at ni updated_at
    public $timestamps = false;

    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'ID_CLIENTE',
        'NOMBRES_CLIENTE',
        'APELLIDOS_CLIENTE',
        'FECHA_VENTA',
        'SUBTOTAL',
        'IGV',
        'TOTAL',
        'ID_PAGO',
        'ID_DOCUMENTO',
        'REGISTRADO_POR',
        'PRODUCTOS' // 🔥 Campo JSON
    ];

    // =========================================================
    // 🔗 RELACIONES
    // =========================================================

    /** Relación con CLIENTES */
    public function cliente()
    {
        return $this->belongsTo(ClientesModel::class, 'ID_CLIENTE', 'ID_CLIENTE');
    }

    /** Relación con MÉTODOS DE PAGO */
    public function metodoPago()
    {
        return $this->belongsTo(MetodospagoModel::class, 'ID_PAGO', 'ID_PAGO');
    }

    /** Relación con TIPO DE DOCUMENTO */
    public function tipoDocumento()
    {
        return $this->belongsTo(TipodocumentoModel::class, 'ID_DOCUMENTO', 'ID_DOCUMENTO');
    }

    // =========================================================
    // ⚙️ MÉTODOS AUXILIARES
    // =========================================================

    /** 🔥 Devuelve los productos del JSON en formato array */
    public function getProductosAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    /** 🔥 Permite guardar productos como JSON automáticamente */
    public function setProductosAttribute($value)
    {
        $this->attributes['PRODUCTOS'] = json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    /** 
     * Calcula subtotal, IGV y total basándose en el JSON PRODUCTOS 
     */
    public function calcularTotales()
    {
        $productos = $this->PRODUCTOS;

        $subtotal = 0;

        foreach ($productos as $item) {
            $subtotal += ($item['cantidad'] * $item['precio']);
        }

        $igv = round($subtotal * 0.18, 2);
        $total = round($subtotal + $igv, 2);

        $this->SUBTOTAL = $subtotal;
        $this->IGV = $igv;
        $this->TOTAL = $total;

        return $this;
    }

    /** Muestra nombre completo del cliente */
    public function getNombreCompletoClienteAttribute()
    {
        return trim(($this->NOMBRES_CLIENTE ?? '') . ' ' . ($this->APELLIDOS_CLIENTE ?? ''));
    }
}
