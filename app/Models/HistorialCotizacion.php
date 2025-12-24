<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialCotizacion extends Model
{
    protected $table = 'historial_cotizaciones';
    protected $guarded = [];

    public function cotizacion()
    {
        return $this->belongsTo(Cotizacion::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
