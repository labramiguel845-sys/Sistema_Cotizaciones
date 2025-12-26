<?php

namespace App\Filament\Resources\Proveedors\Pages;

use App\Filament\Resources\Proveedors\ProveedorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;

class EditProveedor extends EditRecord
{
    protected static string $resource = ProveedorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $usuario = $this->record->user;

        // Rellenamos los campos del formulario con los datos del usuario
        $data['user_name'] = $usuario->name;
        $data['user_email'] = $usuario->email;
        
        // No rellenamos password porque es secreto, se deja en blanco
        
        return $data;
    }

    // 2. GUARDAR DATOS: Actualizamos el Usuario manualmente y limpiamos el array
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Obtenemos el usuario vinculado
        $usuario = $this->record->user;

        // Preparamos los datos a actualizar en la tabla 'users'
        $datosUsuario = [
            'name'  => $data['user_name'],
            'email' => $data['user_email'],
        ];

        if (!empty($data['user_password'])) {
            $datosUsuario['password'] = Hash::make($data['user_password']);
        }

        // Guardamos los cambios en la tabla users
        $usuario->update($datosUsuario);

        // LIMPIEZA: Borramos estos campos del array $data para que Filament
        // no intente guardarlos en la tabla 'proveedores' (porque no existen ahí)
        unset($data['user_name']);
        unset($data['user_email']);
        unset($data['user_password']);
        unset($data['user_password_confirmation']);

        return $data; // Ahora $data solo tiene info de la empresa (RUC, Teléfono, etc.)
    }
}
