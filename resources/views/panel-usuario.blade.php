<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resort Digital - Panel de Usuario</title>
</head>
<body>
    <h1>Habitación del Cliente</h1>
    <p>¡Bienvenido a tu habitación privada, {{ auth()->user()->name }}! (Edad: {{ auth()->user()->age }} años)</p>

    @if (session('error'))
        <div style="color: red; font-weight: bold;">
            {{ session('error') }}
        </div>
    @endif

    <nav>
        <ul>
            <li><a href="{{ url('/') }}">Inicio</a></li>
            <li><a href="{{ url('/casino') }}">Ir al Casino (+18)</a></li>
            <li><a href="{{ url('/admin') }}">Oficina de Dirección (Solo Admin)</a></li>
        </ul>
    </nav>

    <form action="{{ url('/logout') }}" method="POST">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</body>
</html>
