<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CotizacionOferta extends Model
{
    protected $guarded = [];

    protected $casts = [
        'precio_ofertado' => 'decimal:2',
        'es_ganadora' => 'boolean',
    ];

    public function cotizacion()
    {
        return $this->belongsTo(Cotizacion::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(User::class, 'proveedor_id');
    }

    public function proveedore() 
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }
}
