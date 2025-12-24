<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DireccionEnvio extends Model
{
    protected $table = 'direcciones_envio'; 
    protected $guarded = [];

    protected $casts = [
        'es_principal' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
