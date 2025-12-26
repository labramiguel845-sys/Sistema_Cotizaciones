<?php

namespace App\Filament\Resources\Proveedors\Pages;

use App\Filament\Resources\Proveedors\ProveedorResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateProveedor extends CreateRecord
{
    protected static string $resource = ProveedorResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = User::create([
            'name'     => $data['user_name'],
            'email'    => $data['user_email'],
            'password' => Hash::make($data['user_password']),
        ]);

        $user->assignRole('proveedor');
        $data['user_id'] = $user->id;

        unset($data['user_name']);
        unset($data['user_email']);
        unset($data['user_password']);
        unset($data['user_password_confirmation']); 


        return $data;
    }
}
