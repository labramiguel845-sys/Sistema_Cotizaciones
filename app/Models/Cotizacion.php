<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{

    protected $table = 'cotizaciones';
    protected $guarded = [];

    protected $casts = [
        'fecha_pago' => 'datetime',
        'subtotal_proveedor' => 'decimal:2',
        'margen_ganancia' => 'decimal:2',
        'total_cliente' => 'decimal:2',
    ];

    public function cliente()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles()
    {
        return $this->hasMany(CotizacionDetalle::class);
    }

    public function ofertas()
    {
        return $this->hasMany(CotizacionOferta::class);
    }

    public function historial()
    {
        return $this->hasMany(HistorialCotizacion::class, 'cotizacion_id');
    }

    public function ofertaGanadora()
    {
        return $this->hasOne(CotizacionOferta::class)->where('estado', 'ganadora');
    }
}
