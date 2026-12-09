<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resort Digital - Inicio</title>
</head>
<body>
    <h1>Bienvenido al Resort Digital</h1>
    <p>Explora nuestras zonas públicas o accede a tu habitación privada, el casino para adultos o la oficina de dirección.</p>

    <nav>
        <ul>
            <li><a href="{{ url('/') }}">Inicio</a></li>
            @auth
                <li><a href="{{ url('/panel') }}">Panel de Usuario (Habitación)</a></li>
                <li><a href="{{ url('/casino') }}">Casino (Solo +18)</a></li>
                <li><a href="{{ url('/admin') }}">Panel de Administración</a></li>
                <li>
                    <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit">Cerrar sesión</button>
                    </form>
                </li>
            @else
                <li><a href="{{ url('/login') }}">Iniciar sesión</a></li>
                <li><a href="{{ url('/register') }}">Registrarse</a></li>
            @endauth
        </ul>
    </nav>
</body>
</html>
