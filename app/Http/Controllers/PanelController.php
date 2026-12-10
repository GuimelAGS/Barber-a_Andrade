<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    private int $meta = 10;

    public function index()
    {
        return view('barbero.panel', [
            'clients' => Client::orderBy('name')->get(),
            'meta'    => $this->meta,
        ]);
    }

    public function store(Request $request)
    {
        // Dejamos solo los últimos 10 dígitos del teléfono
        $request->merge([
            'phone' => substr(preg_replace('/\D/', '', (string) $request->input('phone')), -10),
        ]);

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'phone' => ['required', 'digits:10', 'unique:clients,phone'],
        ], [
            'name.required'  => 'Escribe el nombre del cliente.',
            'phone.required' => 'Escribe el teléfono.',
            'phone.digits'   => 'El teléfono debe tener 10 dígitos.',
            'phone.unique'   => 'Ese teléfono ya está registrado.',
        ]);

        Client::create($data);

        return back()->with('ok', 'Cliente registrado.');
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