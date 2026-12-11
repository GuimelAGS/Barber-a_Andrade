<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Mi tarjeta · Barbería Andrade</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
<link rel="stylesheet" href="{{ asset('css/tarjeta.css') }}">
</head>
<body>
<main class="tarjeta"><div class="box">

  <img class="name" src="{{ asset('img/mi-nombre.jpeg') }}" alt="Barbería Andrade">

  <div class="card">
    <div class="hello">
      <h1>Hola, {{ $client->name }}</h1>
      <p class="sub">Esta es tu tarjeta de sellos</p>
    </div>

    {{-- BARRA DE PROGRESO --}}
    @php
      $sellos = min($client->stamps, $meta);
      $porcentaje = ($sellos / $meta) * 100;
    @endphp
    <div class="progress"><span style="width: {{ $porcentaje }}%"></span></div>
    <div class="count">
      <span>{{ $sellos }} de {{ $meta }} sellos</span>
      <span>{{ round($porcentaje) }}%</span>
    </div>

    {{-- SELLOS --}}
    <div class="stamp-grid">
      @for ($i = 1; $i <= $meta; $i++)
        <div class="stamp {{ $i <= $sellos ? 'on' : '' }}">{{ $i }}</div>
      @endfor
    </div>

    {{-- RECOMPENSA --}}
    @if ($client->stamps >= $meta)
      <div class="reward">
        <b>¡Recompensa disponible!</b>
        <span>Muestra esta pantalla al barbero para canjearla.</span>
      </div>
    @else
      <p class="sub" style="text-align:center;margin:0">
        Te {{ $meta - $client->stamps === 1 ? 'falta' : 'faltan' }}
        {{ $meta - $client->stamps }}
        {{ $meta - $client->stamps === 1 ? 'sello' : 'sellos' }}
        para tu recompensa.
      </p>
    @endif
  </div>

@auth
  <a class="link leave" href="{{ route('panel') }}">← Regresar al panel</a>
@else
  <a class="link leave" href="{{ route('login') }}">Salir</a>
@endauth

</div></main>
</body>
</html>