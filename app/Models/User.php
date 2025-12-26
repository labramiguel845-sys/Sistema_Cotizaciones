<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'last_name',     
        'document_type',   
        'document_number', 
        'phone',           
        'address',        
        'email',
        'password',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function perfilNegocio()
    {
        return $this->hasOne(PerfilNegocio::class);
    }

    public function direccionesEnvio()
    {
        return $this->hasMany(DireccionEnvio::class);
    }

    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class, 'user_id');
    }

    public function productos()
    {
        return $this->hasMany(Producto::class, 'user_id');
    }

    public function ofertas()
    {
        return $this->hasMany(CotizacionOferta::class, 'proveedor_id');
    }

    public function proveedor()
    {
        return $this->hasOne(Proveedor::class);
    }


    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->hasRole('super_admin');
        }

        if ($panel->getId() === 'app') {
            return $this->hasRole('panel_user') || $this->hasRole('super_admin');
        }

        if ($panel->getId() === 'proveedor') {
            return $this->hasRole('proveedor');
        }

        return false;
    }
    
    public function getFilamentName(): string
    {
        return "{$this->name} {$this->last_name}";
    }
}
