<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resort Digital - Casino</title>
</head>
<body>
    <h1>Casino del Resort (Solo Adultos)</h1>
    <p>Bienvenido a la sala de juegos, {{ auth()->user()->name }}. Disfruta de la experiencia exclusiva para mayores de 18 años.</p>

    <nav>
        <ul>
            <li><a href="{{ url('/panel') }}">Volver a mi habitación</a></li>
            <li><a href="{{ url('/') }}">Inicio</a></li>
        </ul>
    </nav>
</body>
</html>
