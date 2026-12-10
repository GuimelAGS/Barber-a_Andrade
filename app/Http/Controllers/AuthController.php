<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function clientLogin(Request $request)
    {
        $digits = preg_replace('/\D/', '', (string) $request->input('phone'));

        if (strlen($digits) < 10) {
            return back()->withErrors(['phone' => 'Ingresa un teléfono de 10 dígitos.'])->withInput();
        }

        $client = Client::where('phone', substr($digits, -10))->first();

        if (! $client) {
            return back()->withErrors(['phone' => 'No encontramos ese teléfono. Pídele al barbero que te registre.'])->withInput();
        }

        return redirect()->route('cliente.tarjeta', $client->token);
    }

    public function barberLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ], [
            'email.required'    => 'Escribe tu correo.',
            'email.email'       => 'Escribe un correo válido.',
            'password.required' => 'Escribe tu contraseña.',
            'password.min'      => 'La contraseña debe tener al menos 6 caracteres.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('panel'));
        }

        return back()->withErrors(['email' => 'Correo o contraseña incorrectos.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function card(string $token)
    {
        $client = Client::where('token', $token)->firstOrFail();

        return view('cliente.tarjeta', ['client' => $client, 'meta' => 10]);
    }
}