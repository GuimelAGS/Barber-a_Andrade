<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Panel · Barbería Andrade</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
<link rel="stylesheet" href="{{ asset('css/panel.css') }}">
</head>
<body>
<div class="page">

  {{-- ENCABEZADO --}}
  <header class="top">
    <img class="name" src="{{ asset('img/mi-nombre.jpeg') }}" alt="Barbería Andrade">
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button class="btn btn-sm btn-line" type="submit">Cerrar sesión</button>
    </form>
  </header>

  <h1>Hola, {{ auth()->user()->name }}</h1>
  <p class="sub">Registra clientes, suma sellos y canjea recompensas.</p>

  {{-- MENSAJE DE ÉXITO --}}
  @if (session('ok'))
    <p class="msg ok" role="status">{{ session('ok') }}</p>
  @endif

  {{-- ESTADÍSTICAS --}}
  <section class="stats">
    <div class="stat"><b>{{ $clients->count() }}</b><span>Clientes</span></div>
    <div class="stat"><b>{{ $clients->sum('stamps') }}</b><span>Sellos</span></div>
    <div class="stat"><b>{{ $clients->where('stamps', '>=', $meta)->count() }}</b><span>Por canjear</span></div>
  </section>

  {{-- REGISTRAR CLIENTE --}}
  <section class="card">
    <h1>Nuevo cliente</h1>
    <p class="sub">Agrega a un cliente con su teléfono para que pueda ver su tarjeta.</p>
    <form method="POST" action="{{ route('clientes.store') }}" novalidate>
      @csrf
      <div class="row">
        <div>
          <label for="name">Nombre</label>
          <input id="name" name="name" type="text" placeholder="Juan Pérez" value="{{ old('name') }}">
        </div>
        <div>
          <label for="phone">Teléfono</label>
          <input id="phone" name="phone" type="tel" inputmode="tel" placeholder="492 123 4567" value="{{ old('phone') }}">
        </div>
        <button class="btn" type="submit">Registrar</button>
      </div>
      <p class="msg" role="alert">{{ $errors->first('name') ?: $errors->first('phone') }}</p>
    </form>
  </section>


  {{-- BARBEROS --}}
  <section class="card">
    <h1>Barberos</h1>
    <p class="sub">Quienes pueden entrar a este panel.</p>

    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Nombre</th><th>Correo</th></tr>
        </thead>
        <tbody>
        @foreach ($barbers as $barber)
          <tr>
            <td>{{ $barber->name }}</td>
            <td>{{ $barber->email }}</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>

    <form method="POST" action="{{ route('barberos.store') }}" novalidate style="margin-top:24px">
      @csrf
      <div class="row">
        <div>
          <label for="barber_name">Nombre</label>
          <input id="barber_name" name="barber_name" type="text" placeholder="Pedro Andrade" value="{{ old('barber_name') }}">
        </div>
        <div>
          <label for="barber_email">Correo</label>
          <input id="barber_email" name="barber_email" type="email" placeholder="pedro@andrade.com" value="{{ old('barber_email') }}">
        </div>
        <div>
          <label for="barber_password">Contraseña</label>
          <input id="barber_password" name="barber_password" type="password" placeholder="Mínimo 8 caracteres" autocomplete="new-password">
        </div>
      </div>
      <button class="btn" type="submit">Agregar barbero</button>
      <p class="msg" role="alert">{{ $errors->first('barber_name') ?: ($errors->first('barber_email') ?: $errors->first('barber_password')) }}</p>
    </form>
  </section>


  {{-- LISTA DE CLIENTES --}}
  <section class="card">
    <h1>Clientes</h1>
    <p class="sub">La meta es de {{ $meta }} sellos por recompensa.</p>

    @if ($clients->isEmpty())
      <p class="empty">Todavía no hay clientes registrados.</p>
    @else
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Cliente</th>
              <th>Teléfono</th>
              <th>Sellos</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
          @foreach ($clients as $client)
            <tr>
              <td>{{ $client->name }}</td>
              <td>{{ $client->phone }}</td>
              <td>
                <span class="dots">{{ str_repeat('●', min($client->stamps, $meta)) }}{{ str_repeat('○', max($meta - $client->stamps, 0)) }}</span>
                <small class="link">{{ $client->stamps }}/{{ $meta }}</small>
              </td>
              <td>
                <div class="acts">
                  <form method="POST" action="{{ route('clientes.stamp', $client) }}">
                    @csrf
                    <button class="btn btn-sm" type="submit">+ Sello</button>
                  </form>

                  @if ($client->stamps >= $meta)
                    <form method="POST" action="{{ route('clientes.redeem', $client) }}">
                      @csrf
                      <button class="btn btn-sm btn-gold" type="submit">Canjear</button>
                    </form>
                  @endif

                  <a class="link" href="{{ route('cliente.tarjeta', $client->token) }}" target="_blank">Ver tarjeta</a>
                </div>
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>

</div>
</body>
</html>