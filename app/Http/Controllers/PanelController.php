<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    private int $meta = 10;

public function index()
{
    return view('barbero.panel', [
        'clients' => Client::orderBy('name')->get(),
        'barbers' => User::orderBy('name')->get(),
        'meta'    => $this->meta,
    ]);
}

public function storeBarber(Request $request)
{
    $data = $request->validate([
        'barber_name'     => ['required', 'string', 'max:100'],
        'barber_email'    => ['required', 'email', 'unique:users,email'],
        'barber_password' => ['required', 'min:8'],
    ], [
        'barber_name.required'     => 'Escribe el nombre del barbero.',
        'barber_email.required'    => 'Escribe el correo del barbero.',
        'barber_email.email'       => 'Escribe un correo válido.',
        'barber_email.unique'      => 'Ese correo ya está registrado.',
        'barber_password.required' => 'Escribe una contraseña.',
        'barber_password.min'      => 'La contraseña debe tener al menos 8 caracteres.',
    ]);

    User::create([
        'name'     => $data['barber_name'],
        'email'    => $data['barber_email'],
        'password' => $data['barber_password'],
    ]);

    return back()->with('ok', 'Barbero registrado.');
}

    public function stamp(Client $client)
    {
        if ($client->stamps >= $this->meta) {
            return back()->with('ok', $client->name . ' ya tiene la tarjeta completa. Canjea la recompensa.');
        }

        $client->increment('stamps');

        return back()->with('ok', 'Sello agregado a ' . $client->name . '.');
    }

    public function redeem(Client $client)
    {
        if ($client->stamps < $this->meta) {
            return back()->with('ok', 'A ' . $client->name . ' todavía le faltan sellos.');
        }

        $client->decrement('stamps', $this->meta);

        return back()->with('ok', 'Recompensa canjeada por ' . $client->name . '.');
    }
}