<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Barbería Andrade · Acceso</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body data-tab="{{ $errors->has('email') || $errors->has('password') ? 'admin' : 'client' }}">
<div class="wrap">
 <section class="brand"><img src="{{ asset('img/mi-logo.png') }}" alt="Barbería Andrade"></section>
 <main class="side"><div class="box">
  <img class="name" src="{{ asset('img/mi-nombre.png') }}" alt="Barbería Andrade">
  <div class="tabs" role="tablist">
   <button class="tab" role="tab" id="t-client" aria-selected="true" aria-controls="f-client">Cliente</button>
   <button class="tab" role="tab" id="t-admin" aria-selected="false" aria-controls="f-admin">Barbero</button>
  </div>
  <div class="card">

   <form id="f-client" method="POST" action="{{ route('cliente.login') }}" novalidate>
    @csrf
    <h1>Mi tarjeta</h1>
    <p class="sub">Consulta tus sellos y recompensas con tu número de teléfono. Sin contraseñas.</p>
    <label for="phone">Teléfono</label>
    <input id="phone" name="phone" type="tel" inputmode="tel" placeholder="492 123 4567" autocomplete="tel" value="{{ old('phone') }}">
    <button class="btn" type="submit">Ver mi tarjeta</button>
    <p class="msg" role="alert">{{ $errors->first('phone') }}</p>
    <p class="hint">También puedes entrar con tu enlace personal o tu QR.</p>
   </form>

   <form id="f-admin" method="POST" action="{{ route('barbero.login') }}" novalidate hidden>
    @csrf
    <h1>Panel del barbero</h1>
    <p class="sub">Acceso exclusivo para registrar clientes, sellos y canjes.</p>
    <label for="email">Correo</label>
    <input id="email" name="email" type="email" placeholder="barbero@andrade.com" autocomplete="username" value="{{ old('email') }}">
    <label for="pass">Contraseña</label>
    <div class="field">
      <input id="pass" name="password" type="password" placeholder="••••••••" autocomplete="current-password">
      <button class="eye" type="button" aria-label="Mostrar contraseña">Ver</button>
    </div>
    <button class="btn" type="submit">Entrar al panel</button>
    <p class="msg" role="alert">{{ $errors->first('email') ?: $errors->first('password') }}</p>
   </form>

  </div>
 </div></main>
</div>
<script src="{{ asset('js/login.js') }}"></script>
</body>
</html>