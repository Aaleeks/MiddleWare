<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resort Digital - Oficina de Dirección</title>
</head>
<body>
    <h1>Oficina de Dirección (Panel de Administración)</h1>
    <p>Bienvenido, administrador {{ auth()->user()->name }}. Aquí puedes gestionar la operativa del Resort Digital.</p>

    <nav>
        <ul>
            <li><a href="{{ url('/panel') }}">Ir a mi habitación</a></li>
            <li><a href="{{ url('/') }}">Inicio</a></li>
        </ul>
    </nav>
</body>
</html>
