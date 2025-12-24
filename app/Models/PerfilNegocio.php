<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerfilNegocio extends Model
{
    protected $table = 'perfiles_negocio'; 
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
