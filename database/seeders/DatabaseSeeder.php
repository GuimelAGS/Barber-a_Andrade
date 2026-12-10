<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email    = env('BARBER_EMAIL', 'barbero@andrade.com');
        $password = env('BARBER_PASSWORD', app()->isProduction() ? null : 'secreto123');

        // En producción solo crea al barbero si tú pones BARBER_PASSWORD.
        // updateOrCreate actualiza la contraseña si el correo ya existe.
        if ($password) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => 'Barbero Andrade', 'password' => $password]
            );
        }

        // El cliente de prueba solo se crea en tu PC, no en internet
        if (! app()->isProduction()) {
            Client::firstOrCreate(
                ['phone' => '4921234567'],
                ['name' => 'Cliente Prueba', 'stamps' => 3]
            );
        }
    }
}