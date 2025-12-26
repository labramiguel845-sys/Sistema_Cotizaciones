<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $guarded = []; 

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
